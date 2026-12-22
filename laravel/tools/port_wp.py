#!/usr/bin/env python3
"""Copy functions and classes (capitalised names) from WordPress core into the Bridge.

    python laravel/tools/port_wp.py --wp <unpacked wordpress> esc_html absint ...

WordPress is GPL-2.0-or-later, so its code may be included in this GPL-3.0 package.
"""
import argparse
import re
import sys
from pathlib import Path

sys.path.insert(0, str(Path(__file__).parent))
from extract_hooks import read, scan_wp, tokenize  # noqa: E402

BRIDGE = Path(__file__).resolve().parents[1] / 'src/Bridge/WordPress/Functions'


def function_source(src, name):
    """Docblock and body of a global function."""
    toks = tokenize(src)
    for i, t in enumerate(toks):
        if t.text != 'function' or i + 1 >= len(toks):
            continue
        j = i + 2 if toks[i + 1].text == '&' else i + 1
        if toks[j].text.lower() != name:
            continue
        start = toks[i - 1].start if i and toks[i - 1].kind == 'doc' else t.start
        depth = 0
        for u in toks[j:]:
            if u.text == '{':
                depth += 1
            elif u.text == '}':
                depth -= 1
                if depth == 0:
                    return src[start:u.end]
    return None


def defined():
    found = set()
    for p in BRIDGE.glob('*.php'):
        found.update(n.lower() for n in re.findall(r'^\s*function\s+&?\s*(\w+)', read(p), re.M))
    return found


def port(wp, names):
    funcs, _ = scan_wp(wp)
    have, done = defined(), []
    for name in (n.lower() for n in names):
        if name in have:
            continue
        rel = funcs.get(name)
        code = function_source(read(wp / rel), name) if rel else None
        if not code:
            print(f'not found in WordPress: {name}', file=sys.stderr)
            continue
        target = BRIDGE / Path(rel).name
        if not target.exists():
            target.write_text(f'<?php\n\n// Copied from WordPress {rel} by tools/port_wp.py. GPL-2.0-or-later.\n',
                              encoding='utf-8', newline='\n')
        with target.open('a', encoding='utf-8', newline='\n') as f:
            f.write(f"\nif ( ! function_exists( '{name}' ) ) {{\n{code}\n}}\n")
        have.add(name)
        done.append((name, rel))
    return done


def port_class(wp, name):
    """Copy the whole core file of a class into Bridge/WordPress/Classes."""
    _, classes = scan_wp(wp)
    rel = classes.get(name)
    target = BRIDGE.parent / 'Classes' / f"class-{name.lower().replace('_', '-')}.php"
    if not rel or target.exists():
        return None
    body = read(wp / rel).split('\n', 1)[1]
    target.write_text(f'<?php\n\n// Copied from WordPress {rel} by tools/port_wp.py. GPL-2.0-or-later.\n{body}',
                      encoding='utf-8', newline='\n')
    return rel


if __name__ == '__main__':
    ap = argparse.ArgumentParser()
    ap.add_argument('--wp', type=Path, required=True)
    ap.add_argument('names', nargs='+')
    a = ap.parse_args()
    wp = a.wp.resolve()
    for name in (n for n in a.names if n[0].isupper()):
        print(f'{name}  <- {port_class(wp, name)}')
    for name, rel in port(wp, [n for n in a.names if not n[0].isupper()]):
        print(f'{name}  <- {rel}')
