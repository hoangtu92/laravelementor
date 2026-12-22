# Elementor inside Laravel: plan

## Goal

A Composer package that gives a Laravel app the Elementor backend editor and frontend renderer,
usable from Blade, extensible with Elementor's own widget API.

## Decisions

1. Frozen at Elementor 4.4.4, on the branch `laravel`. No upstream merges; later fixes and
   features are written here.
2. This repository is the package. Elementor's source may be changed, moved or deleted.
3. New Laravel and emulation code goes under `laravel/`.
4. Only the editor and the renderer are in scope. wp-admin screens, Pro features, cloud library,
   AI and promotions can be removed.
5. Widgets are written against `\\Elementor\\Widget_Base`.

## What we are up against

Measured on the frozen source (see [hooks/README.md](hooks/README.md)):

| Surface | Unique names |
|---|---|
| Actions fired by Elementor | 165 |
| Filters applied by Elementor | 292 |
| WordPress-side hook names it listens to | 236 |
| WordPress functions it calls | 418 |
| Browser-side hooks | 52 |

Hooks are the easy part: the work is in
the WordPress functions, the WordPress database shape and the editor's JavaScript.

## Blockers to know first

- **No built files yet.** `assets/js`, `assets/css` and `vendor_prefixed/` have to be built with npm
  and Composer and committed, because installing via git runs neither. Adjust `.gitignore` for that.
- **WordPress JavaScript.** The editor depends on scripts that ship with WordPress (jQuery,
  Backbone, Underscore, `wp.*`, the media library). The package has to include them.
- **`__()` collision.** Laravel and WordPress both declare a global `__()`. Ours must load before
  `vendor/autoload.php` and accept both forms. With the source now ours, renaming Elementor's calls
  is the other option.
- **Composer dependencies.** `elementor/wp-one-package`, `elementor/elementor-mcp-composer` and
  `automattic/jetpack-autoloader` were removed from `composer.json`: an app cannot resolve the first
  two through this package. The code that uses them checks that they exist. `composer.lock` is stale until `composer update`.
- **Tooling.** PHP, Composer and Node were not found on this machine's PATH.
- **License.** GPLv3: the package stays GPL-compatible.

## Architecture

```
Blade tag / editor route
        |
laravel/src   API, controllers, models, gates
        |
laravel/src/Bridge   WordPress functions, classes, hooks, $wpdb, script queue
        |
Elementor source (includes/, core/, modules/, assets/)
```

- One Bridge file per WordPress core file, matching [hooks/wp-api.md](hooks/wp-api.md).
- A function not implemented yet throws with its name.
- Nonces map to CSRF, `current_user_can` to Gate, options to database and cache.
- WordPress-shaped tables with a package prefix, plus a polymorphic link to any Eloquent model.

## Steps

1. **Environment.** Install PHP 8.2+, Composer, Node 24.15+. Build assets once and confirm the
   untouched source builds. Commit the baseline. Create a playground Laravel app outside this repo.
2. **Boot spike.** Hook engine, constants, load `elementor.php`, implement whatever throws.
   Done when `elementor/init` fires and core widgets are listed.
   **Passed** on PHP 8.6 and Laravel 13 (`php artisan elementor:boot`, command line only).
   At the time, the database was a stand-in.
3. **Data.** Migrations, `$wpdb` adapter, documents, default Kit.
   Done when a document saves and reads back equal.
   **Passed** on SQLite; MySQL not tried. No revisions, terms or media yet.
4. **Renderer.** Script and style queue, CSS generation, `<x-elementor::render :for="$page" />`.
   **Partly done:** `php artisan elementor:render` produces HTML, CSS and scripts from JSON; all 50
   widgets render with default settings (not checked visually). `<x-elementor::render :elements="..." />` and asset
   publishing work. `:for="$model"` works. Still to do:
   embeds.
5. **Editor.** Editor route, `elementor_ajax` and REST endpoints, preview, media library,
   `<x-elementor::builder :for="$page" />`.
   **Partly done:** `/elementor/edit/{id}` loads; changing settings, adding a widget, the text editor
   and publishing were tried in headless Edge. The media library
   uploads, lists, searches, edits and deletes images. `<x-elementor::builder :for="$page" />` links to the editor
   and Exit returns. Still to do: templates, global colours and fonts, revisions, MySQL.
   Removed because they only serve Elementor's hosted services: telemetry event tracker,
   cloud library and AI modules. WordPress's browser files are refreshed with
   `python laravel/tools/copy_wp_assets.py --wp <wordpress dir>`.
6. **Extension.** `Elementor::widgets([...])` and `php artisan elementor:make-widget`.
   **Done** for widgets. Dynamic tags, custom controls and widget scripts or styles have no helper;
   they use Elementor\'s own hooks and are untried.
7. **Trim.** Delete modules and packages not loaded while editing, saving and rendering, in small
   batches with tests after each.
8. **Harden.** Review HTML widget, SVG upload and editor permissions.

## Layout

```
./                          repository and package root
├── composer.json
├── elementor.php, includes/, core/, modules/, assets/, packages/   Elementor, ours to change
└── laravel/
    ├── config/ database/ routes/ resources/
    ├── src/                Bootstrap, Bridge, Documents, Http, View, Widgets, Console
    ├── stubs/ tests/ tools/
    └── docs/
```
