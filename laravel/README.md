# laravelementor

Elementor 4.4.4, frozen and refactored to run inside Laravel. Early skeleton: the editor does not run yet.

- Plan: [docs/PLAN.md](docs/PLAN.md)
- Hook reference: [docs/hooks/README.md](docs/hooks/README.md)

## Setup in an app

Add this line before `require ... vendor/autoload.php` in both `artisan` and `public/index.php`
(it lets Laravel's and WordPress's `__()` coexist):

```php
require __DIR__.'/vendor/laravelementor/laravelementor/laravel/src/Bootstrap/i18n.php'; // public/: '/../vendor/...'
```

Then check the boot with `php artisan elementor:boot`.

## Use

Publish the browser files once, and again after rebuilding them:

```
php artisan vendor:publish --tag=elementor-assets --force
```

Place saved Elementor content (`_elementor_data`, as JSON or an array) in any view:

```blade
<x-elementor::render :elements="$page->content" />
```

The stylesheets and scripts are added to `<head>` and before `</body>` automatically.
Content is printed as HTML, including raw HTML widgets, so only render content from people you trust.
Not supported yet: Octane, or several web requests in one PHP process.

Licensed GPL-3.0-or-later. Based on Elementor, (c) Elementor.com, GPLv3.
