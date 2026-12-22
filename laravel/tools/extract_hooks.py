#!/usr/bin/env python3
"""Build the hook/filter and WordPress API reference from the Elementor source.

Run from the package root; re-run after refactoring:

    python laravel/tools/extract_hooks.py [--wp path/to/wordpress]

--wp points at an unpacked WordPress core. With it, wp-api.md is generated too.
"""
import argparse
import collections
import json
import re
from pathlib import Path

SKIP_DIRS = {'vendor', 'vendor_prefixed', 'node_modules', 'tests', 'test', '__tests__',
             '__mocks__', 'dist', 'build', 'php-scoper', 'phpcs-rules', '.git', 'laravel'}

FIRE = {
    'do_action': 'action', 'do_action_ref_array': 'action', 'do_action_deprecated': 'action',
    'apply_filters': 'filter', 'apply_filters_ref_array': 'filter', 'apply_filters_deprecated': 'filter',
}
LISTEN = {'add_action': 'action', 'add_filter': 'filter'}

TOKEN = re.compile(r'''
    (?P<doc>/\*\*.*?\*/)
  | (?P<comment>/\*.*?\*/|(?://|\#(?!\[))(?:(?!\?>)[^\n])*)
  | (?P<heredoc><<<[ \t]*(?P<q>["']?)(?P<tag>\w+)(?P=q)\r?\n.*?\n[ \t]*(?P=tag)\b)
  | (?P<close>\?>)
  | (?P<string>'(?:\\.|[^'\\])*'|"(?:\\.|[^"\\])*")
  | (?P<var>\$\w+)
  | (?P<ident>\\?[A-Za-z_][\w\\]*)
  | (?P<punct>->|\?->|::|\S)
''', re.S | re.X)
OPEN = re.compile(r'<\?(?:php\b|=)', re.I)

Tok = collections.namedtuple('Tok', 'kind text line start end')


def tokenize(src):
    """PHP tokens without inline HTML and ordinary comments."""
    pos, line, counted, out = 0, 1, 0, []
    while True:
        opened = OPEN.search(src, pos)
        if not opened:
            return out
        pos = opened.end()
        while True:
            m = TOKEN.search(src, pos)
            if not m:
                return out
            pos = m.end()
            line += src.count('\n', counted, m.start())
            counted = m.start()
            kind = m.lastgroup
            if kind == 'close':
                out.append(Tok('punct', ';', line, m.start(), m.end()))
                break
            if kind != 'comment':
                out.append(Tok(kind, m.group(), line, m.start(), m.end()))


def files(root, suffixes):
    for p in sorted(root.rglob('*')):
        rel = p.relative_to(root)
        if p.suffix in suffixes and p.is_file() and not SKIP_DIRS.intersection(rel.parts[:-1]):
            yield p, rel.as_posix()


def read(p):
    return p.read_text(encoding='utf-8', errors='replace')


def split_args(toks, i):
    """Arguments of the call whose '(' is toks[i]."""
    depth, args, cur = 0, [], []
    for t in toks[i:]:
        if t.text in ('(', '[', '{'):
            depth += 1
            if depth == 1:
                continue
        elif t.text in (')', ']', '}'):
            depth -= 1
            if depth == 0:
                break
        elif t.text == ',' and depth == 1:
            args.append(cur)
            cur = []
            continue
        cur.append(t)
    if cur:
        args.append(cur)
    return args


def hook_name(arg, src):
    """Literal hook name; dynamic parts are shown as {expression}."""
    parts, cur, depth = [], [], 0
    for t in arg:
        depth += t.text in ('(', '[', '{')
        depth -= t.text in (')', ']', '}')
        if t.text == '.' and depth == 0:
            parts.append(cur)
            cur = []
        else:
            cur.append(t)
    parts.append(cur)
    name = ''
    for part in parts:
        if not part:
            continue
        if len(part) == 1 and part[0].kind == 'string':
            body = part[0].text[1:-1]
            if part[0].text[0] == '"':
                body = re.sub(r'\{(\$[^}]+)\}|(\$\w+(?:->\w+)*)', lambda m: '{%s}' % (m[1] or m[2]), body)
            name += body
        else:
            name += '{%s}' % ' '.join(src[part[0].start:part[-1].end].split())
    return name


def summary(doc):
    """First paragraph of a docblock."""
    out = []
    for raw in doc[3:-2].splitlines():
        text = raw.strip().lstrip('*').strip()
        if text.startswith('@') or (not text and out):
            break
        if text:
            out.append(text)
    return ' '.join(out)


def scan_elementor(root):
    fired, listened, calls, classes, wpdb, defined = [], [], collections.Counter(), collections.Counter(), collections.Counter(), set()
    for path, rel in files(root, {'.php'}):
        src = read(path)
        toks = tokenize(src)
        doc, cls, func = '', '', ''
        for i, t in enumerate(toks):
            prev = toks[i - 1].text if i else ''
            nxt = toks[i + 1] if i + 1 < len(toks) else None
            if t.kind == 'doc':
                doc = t.text
                continue
            if t.text in (';', '{', '}'):
                doc = ''
                continue
            if t.kind == 'var' and t.text == '$wpdb' and nxt and nxt.text == '->' and i + 2 < len(toks):
                wpdb[toks[i + 2].text] += 1
            if t.kind != 'ident':
                continue
            low = t.text.lstrip('\\').lower()
            if low == 'class' and prev != '::' and nxt and nxt.kind == 'ident':
                cls = nxt.text
            elif low == 'function' and nxt and nxt.kind == 'ident':
                func = nxt.text
                defined.add(nxt.text.lower())
            is_call = nxt and nxt.text == '(' and prev not in ('->', '?->', '::', 'function', 'new')
            if prev in ('new', 'extends', 'implements', 'instanceof') or (nxt and nxt.text == '::'):
                classes[t.text.lstrip('\\')] += 1
            if not is_call:
                continue
            calls[low] += 1
            if low in FIRE or low in LISTEN:
                args = split_args(toks, i + 1)
                if not args:
                    continue
                rec = {'name': hook_name(args[0], src), 'file': rel, 'line': t.line,
                       'context': '::'.join(x for x in (cls, func) if x)}
                if low in FIRE:
                    params = args[1:]
                    if low.endswith(('_ref_array', '_deprecated')) and params:
                        params = [params[0]]
                    rec.update(type=FIRE[low], via=low, doc=summary(doc) if doc else '',
                               args=[' '.join(src[a[0].start:a[-1].end].split()) for a in params if a])
                    fired.append(rec)
                else:
                    cb = args[1] if len(args) > 1 else []
                    rec.update(type=LISTEN[low],
                               callback=' '.join(src[cb[0].start:cb[-1].end].split()) if cb else '')
                    listened.append(rec)
    return fired, listened, calls, classes, wpdb, defined


JS_HOOK = re.compile(r'''([\w$.]*[Hh]ooks)\s*\??\.\s*(addAction|addFilter|doAction|applyFilters)\s*\(\s*(['"`])((?:(?!\3).)+)\3''')


def scan_js(root):
    out = []
    for path, rel in files(root, {'.js', '.jsx', '.ts', '.tsx'}):
        if path.name.endswith('.min.js') or rel.startswith('assets/lib/'):
            continue
        src = read(path)
        for m in JS_HOOK.finditer(src):
            out.append({'name': m[4], 'object': m[1], 'method': m[2], 'file': rel,
                        'line': src.count('\n', 0, m.start()) + 1})
    return out


def scan_wp(wp):
    """Global functions and classes declared by WordPress core."""
    funcs, classes = {}, {}
    for path, rel in files(wp, {'.php'}):
        if not rel.startswith(('wp-includes/', 'wp-admin/includes/')):
            continue
        if re.search(r'/(compat[\w-]*\.php|sodium_compat/|php-compat/)', rel):
            continue
        toks = tokenize(read(path))
        if any(t.text == 'namespace' for t in toks[:40]):
            continue
        depth, class_depth, pending = 0, None, False
        for i, t in enumerate(toks):
            nxt = toks[i + 1] if i + 1 < len(toks) else None
            if t.text == '{':
                depth += 1
                if pending:
                    class_depth, pending = depth, False
            elif t.text == '}':
                if depth == class_depth:
                    class_depth = None
                depth -= 1
            elif t.text in ('class', 'interface', 'trait') and nxt and nxt.kind == 'ident' and toks[i - 1].text != '::':
                classes.setdefault(nxt.text, rel)
                pending = True
            elif t.text == 'function' and class_depth is None and nxt:
                name = toks[i + 2] if nxt.text == '&' else nxt
                if name.kind == 'ident':
                    funcs.setdefault(name.text.lower(), rel)
    return funcs, classes


def esc(s):
    return s.replace('|', '\\|').replace('`', "'")


def group_of(name):
    if name.startswith('{'):
        return 'dynamic'
    if not re.match(r'elementor(_pro)?\b', name.replace('/', ' ').replace('_', ' ')):
        return 'other'
    seg = [s for s in name.split('/') if s]
    return '/'.join(seg[:2]) if len(seg) > 2 else (seg[0] if '/' in name else 'elementor_*')


def table(records, title, intro, cols, row):
    groups = collections.defaultdict(lambda: collections.defaultdict(list))
    for r in records:
        groups[group_of(r['name'])][r['name']].append(r)
    total = sum(len(g) for g in groups.values())
    out = ['# ' + title, '', intro, '', f'{total} unique names, {len(records)} call sites. Generated file, do not edit.', '']
    for g in sorted(groups):
        out += [f'## {g}', '', '| ' + ' | '.join(cols) + ' |', '|' + '---|' * len(cols)]
        for name in sorted(groups[g]):
            out.append('| ' + ' | '.join(row(name, groups[g][name])) + ' |')
        out.append('')
    return '\n'.join(out)


def where(rs, limit=3):
    s = '<br>'.join(f"{r['file']}:{r['line']}" for r in rs[:limit])
    return s + (f'<br>+{len(rs) - limit} more' if len(rs) > limit else '')


def fired_row(name, rs):
    args = max((r['args'] for r in rs), key=len)
    doc = next((r['doc'] for r in rs if r['doc']), '')
    mark = ' (deprecated)' if all(r['via'].endswith('_deprecated') for r in rs) else ''
    return [f'`{esc(name)}`{mark}', f'`{esc(", ".join(args))}`' if args else '', esc(doc), where(rs)]


def wp_report(funcs, classes, calls, used_classes, wpdb, defined):
    used = {n: c for n, c in calls.items() if n in funcs and n not in defined}
    by_file = collections.defaultdict(list)
    for n, c in used.items():
        by_file[funcs[n]].append((n, c))
    out = ['# WordPress API used by Elementor', '',
           'What a host has to provide besides hooks. Matched by name against WordPress core; '
           'method calls and calls through variables are not counted. Generated file, do not edit.', '',
           f'**{len(used)} functions** from {len(by_file)} core files, '
           f'**{len([c for c in used_classes if c in classes])} classes**, '
           f'**{len(wpdb)} `$wpdb` members**.', '', '## Functions by core file', '',
           '| Core file | Count | Functions (call sites) |', '|---|---|---|']
    for f, items in sorted(by_file.items(), key=lambda kv: -len(kv[1])):
        out.append(f"| {f} | {len(items)} | " + ', '.join(f'`{n}` ({c})' for n, c in sorted(items, key=lambda x: -x[1])) + ' |')
    out += ['', '## Classes', '', '| Class | Uses | Core file |', '|---|---|---|']
    out += [f'| `{n}` | {c} | {classes[n]} |' for n, c in used_classes.most_common() if n in classes]
    out += ['', '## `$wpdb` members', '', '| Member | Uses |', '|---|---|']
    out += [f'| `{n}` | {c} |' for n, c in wpdb.most_common()]
    return '\n'.join(out) + '\n', len(used)


def main():
    ap = argparse.ArgumentParser()
    ap.add_argument('--elementor', default='.', type=Path)
    ap.add_argument('--out', default='laravel/docs/hooks', type=Path)
    ap.add_argument('--wp', type=Path)
    a = ap.parse_args()
    root, out = a.elementor.resolve(), a.out.resolve()
    out.mkdir(parents=True, exist_ok=True)

    fired, listened, calls, used_classes, wpdb, defined = scan_elementor(root)
    js = scan_js(root)
    version = re.search(r"'ELEMENTOR_VERSION',\s*'([^']+)'", read(root / 'elementor.php'))[1]

    def write(name, text):
        (out / name).write_text(text, encoding='utf-8', newline='\n')

    for kind in ('action', 'filter'):
        write(f'php-{kind}s.md', table(
            [r for r in fired if r['type'] == kind], f'PHP {kind}s fired by Elementor',
            'Extension points your Laravel code can hook into. `{...}` marks a runtime part of the name.',
            ['Hook', 'Arguments', 'Description', 'Fired at'], fired_row))

    outside = [r for r in listened if group_of(r['name']) == 'other']
    write('wp-hooks-required.md', table(
        outside, 'WordPress hooks Elementor listens to',
        'The host (our bridge) has to fire these, or the callbacks never run. '
        '"dynamic" and "elementor_*" names are left out here.',
        ['Hook', 'Type', 'Registered at'],
        lambda n, rs: [f'`{esc(n)}`', rs[0]['type'], where(rs)]))

    write('js-hooks.md', table(
        js, 'JavaScript hooks', 'Editor and frontend `hooks` calls (`elementor.hooks`, `elementorFrontend.hooks`, ...).',
        ['Hook', 'Methods', 'Object', 'Location'],
        lambda n, rs: [f'`{esc(n)}`', ', '.join(sorted({r['method'] for r in rs})),
                       ', '.join(sorted({r['object'] for r in rs})), where(rs)]))

    stats = {'php_actions': len({r['name'] for r in fired if r['type'] == 'action'}),
             'php_filters': len({r['name'] for r in fired if r['type'] == 'filter'}),
             'wp_hooks_required': len({r['name'] for r in outside}),
             'js_hooks': len({r['name'] for r in js})}

    if a.wp:
        report, stats['wp_functions'] = wp_report(*scan_wp(a.wp.resolve()), calls, used_classes, wpdb, defined)
        write('wp-api.md', report)

    write('hooks.json', json.dumps({'elementor': version, 'fired': fired, 'listened': listened, 'js': js}, indent=1))

    rows = [('[php-actions.md](php-actions.md)', 'php_actions', 'Actions Elementor fires'),
            ('[php-filters.md](php-filters.md)', 'php_filters', 'Filters Elementor applies'),
            ('[wp-hooks-required.md](wp-hooks-required.md)', 'wp_hooks_required', 'WordPress hooks the bridge must fire'),
            ('[wp-api.md](wp-api.md)', 'wp_functions', 'WordPress functions, classes and `$wpdb` members to provide'),
            ('[js-hooks.md](js-hooks.md)', 'js_hooks', 'Browser-side hooks')]
    write('README.md', '\n'.join(
        [f'# Elementor {version} hook reference', '', '| File | Unique names | Content |', '|---|---|---|']
        + [f'| {f} | {stats[k]} | {d} |' for f, k, d in rows if k in stats]
        + ['', '`hooks.json` holds every call site for tooling.', '',
           'Regenerate from the package root:', '', '```',
           'python laravel/tools/extract_hooks.py --wp <unpacked wordpress>', '```', '']))
    print(version, stats)


if __name__ == '__main__':
    main()
