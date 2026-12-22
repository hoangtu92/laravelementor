# Updating Elementor and the WordPress parts

For whoever maintains this repository. Applications that only install the package follow
"Updating" in [INSTALL.md](../INSTALL.md) instead.

The package is frozen at **Elementor 4.4.4** and **WordPress 7.2**. Update when you want a fix or
feature, on a separate branch, and test before merging. This procedure has not been run yet: no
Elementor or WordPress update has been made since the package was created.

## Update Elementor

### 1. Merge the new release

```bash
git remote add upstream https://github.com/elementor/elementor.git   # once
git fetch upstream --tags
git checkout -b update-X.Y.Z laravel
git merge X.Y.Z                                                      # release tags have no "v"
```

### 2. Resolve conflicts

These are the Elementor files this package changes. Keep the change unless upstream made it
unnecessary.

| File | Our change |
|---|---|
| `core/base/document.php` | `get_editor_panel_categories()` lists the app's widgets first |
| `core/common/app.php` | telemetry "event tracker" component removed |
| `core/common/modules/ajax/module.php` | `send_success()` uses `wp_send_json()`, leaving Laravel's buffers alone |
| `includes/template-library/manager.php` | cloud source removed; saved templates list without the hosted library |
| `includes/template-library/classes/class-import-images.php` | keeps an image's address when it cannot be downloaded |
| `includes/editor-templates/templates.php` | no cloud source switch, no "Move to" or "Copy to" |
| `assets/dev/js/editor/components/template-library/component.js` | no Blocks or Pages tabs, no cloud quota check |
| `assets/dev/js/editor/components/template-library/manager.js` | no saving to the cloud |
| `core/base/document.php`, `core/document-types/page-base.php`, `modules/library/documents/page.php` | the library opens on saved templates |
| `core/modules-manager.php` | `ai` and `cloud-library` modules removed |
| `core/utils/str.php` | IDN encoding uses `intl`, not WordPress's Requests library |
| `composer.json` | replaced by the package's own. Keep ours, add any new runtime dependency |
| `.gitignore` | rules for WordPress's `vendor` folder |
| `vendor_prefixed/.gitignore` | Twig is committed |
| `php-scoper/twig-inc.php` | Windows path fix |
| `scripts/vite/plugins/*.mjs` (4 files) | Windows path fixes |
| `scripts/vite/assemble-plugin.mjs` | copies `INSTALL.md` into `build/` |
| `.github/` | deleted. Delete it again if the merge brings files back |

For the current list: `git diff --stat X.Y.Z HEAD -- . ':!laravel' ':!vendor_prefixed' ':!.github'`.

Also check whether the release added modules that only serve Elementor's hosted services.

### 3. Rebuild

Commit the merge first: the Twig step overwrites the two Composer files for a moment, and then
discards uncommitted changes to them.

```bash
npm ci --ignore-scripts --no-audit    # Node dependencies only
```

Regenerate Twig with upstream's Composer files, which declare it:

```bash
git checkout X.Y.Z -- composer.json composer.lock
composer install --no-scripts
composer run php-scoper
git checkout HEAD -- composer.json composer.lock
rm -rf vendor
git add vendor_prefixed/twig
```

Then build:

```bash
npm run build                         # assets, and the installable package in build/
```

### 4. Find what Elementor now needs from WordPress

```bash
python laravel/tools/extract_hooks.py --wp <unpacked wordpress>
git diff laravel/docs/hooks
```

New entries in the WordPress API list are candidates. A missing function shows up as
`Call to undefined function`. Copy it in and repeat:

```bash
python laravel/tools/port_wp.py --wp <unpacked wordpress> function_name WP_Class_Name
```

Do not copy functions that touch the database, users, options or requests without reading them:
several are written for Laravel on purpose (files headed `Written for Laravel`).

## Update the WordPress parts

Only needed when the new Elementor requires a newer WordPress (`Requires at least` in
`elementor.php`), or for a WordPress security fix in the code copied here. WordPress fixes do not
arrive by themselves, so check its security releases from time to time.

Download WordPress and unpack it outside the repository.

### Browser files

Delete the old ones first, so removed files do not linger. These folders hold only WordPress files.

```bash
cd laravel/wordpress
rm -rf wp-includes/js wp-includes/css wp-includes/images wp-includes/fonts
rm -rf wp-admin/js wp-admin/css wp-admin/images
cd ../..
python laravel/tools/copy_wp_assets.py --wp <wordpress>
```

### PHP files used as they are

```bash
for f in wp-includes/version.php wp-includes/class-wp-editor.php wp-includes/media-template.php \
         wp-includes/assets/script-loader-packages.php \
         wp-admin/includes/class-wp-filesystem-base.php wp-admin/includes/class-wp-filesystem-direct.php; do
  cp <wordpress>/$f laravel/wordpress/$f
done
```

Set `$wp_version` in `laravel/src/Bridge/WordPress/constants.php`.

### Script registrations

`script-loader.php` lists the scripts, their versions and dependencies, so it must match the
browser files. It contains only copied code, so copy it again (Git Bash):

```bash
F=laravel/src/Bridge/WordPress/Functions/script-loader.php
names=$(grep -oE '^function &?[A-Za-z0-9_]+' $F | awk '{print $2}' | tr -d '&')
rm $F
python laravel/tools/port_wp.py --wp <wordpress> $names
```

### Other copied functions

`port_wp.py` skips functions that already exist, so it does not refresh them. For a security fix,
find the function in `laravel/src/Bridge/WordPress/`, and replace its body by hand.

These copies were changed on purpose. Keep them changed:

| Function | Change |
|---|---|
| `_wp_image_editor_choose` | returns false: no server-side image editor |
| `load_script_textdomain` | returns false: English only |
| `wp_get_view_transitions_admin_css` | returns nothing: no wp-admin |

## Check before merging

There is no automated test suite for the Laravel layer yet. In a test application:

1. `php artisan elementor:boot` prints the new version.
2. `php artisan migrate`, then `php artisan vendor:publish --tag=elementor-assets --force`.
3. Open an existing page. Public rendering uses different code from the editor, so check both.
4. In the editor, with the browser console open: change a setting, add a widget, use the Text
   Editor, upload and insert an image, publish.
5. Open a custom widget, then use Exit.
6. Check `storage/logs/laravel.log` for errors and `Elementor:` warnings.
7. Check that a user without the gates gets 403.

Back up the database before opening real content with a newer Elementor: it may change how
content is stored, and going back is not supported.
