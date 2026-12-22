#!/usr/bin/env python3
"""Copy the browser files the editor needs from an unpacked WordPress download.

Usage: python laravel/tools/copy_wp_assets.py --wp <wordpress dir>
Unminified files that have a .min sibling, and source maps, are left out.
"""
import argparse
import shutil
from pathlib import Path

FOLDERS = ['wp-includes/js', 'wp-includes/css', 'wp-includes/images', 'wp-includes/fonts',
           'wp-admin/js', 'wp-admin/css', 'wp-admin/images']


def wanted(file: Path) -> bool:
    if file.suffix in ('.map', '.php'):
        return False
    if file.suffix in ('.js', '.css') and not file.stem.endswith('.min'):
        return not file.with_name(f'{file.stem}.min{file.suffix}').exists()
    return True


parser = argparse.ArgumentParser(description=__doc__)
parser.add_argument('--wp', required=True, type=Path)
wp = parser.parse_args().wp
target = Path(__file__).resolve().parent.parent / 'wordpress'
count = size = 0
for folder in FOLDERS:
    for file in (wp / folder).rglob('*'):
        if file.is_file() and wanted(file):
            out = target / file.relative_to(wp)
            out.parent.mkdir(parents=True, exist_ok=True)
            shutil.copyfile(file, out)
            count, size = count + 1, size + file.stat().st_size
print(f'{count} files, {size / 1e6:.1f} MB')
