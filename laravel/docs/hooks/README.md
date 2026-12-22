# Elementor 4.4.4 hook reference

| File | Unique names | Content |
|---|---|---|
| [php-actions.md](php-actions.md) | 165 | Actions Elementor fires |
| [php-filters.md](php-filters.md) | 292 | Filters Elementor applies |
| [wp-hooks-required.md](wp-hooks-required.md) | 236 | WordPress hooks the bridge must fire |
| [wp-api.md](wp-api.md) | 418 | WordPress functions, classes and `$wpdb` members to provide |
| [js-hooks.md](js-hooks.md) | 52 | Browser-side hooks |

`hooks.json` holds every call site for tooling.

Regenerate from the package root:

```
python laravel/tools/extract_hooks.py --wp <unpacked wordpress>
```
