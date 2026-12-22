# laravelementor

To install the built package in an application, see [INSTALL.md](INSTALL.md). To update Elementor or
the WordPress parts, see [docs/UPDATING.md](docs/UPDATING.md).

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

## Editor

Put an edit button next to any model using `HasElementor`:

```blade
<x-elementor::builder :for="$page" />
<x-elementor::builder :for="$page" return="/admin/pages" class="btn">Design</x-elementor::builder>
```

It shows only to people who may edit, creates the page's content on first use, and the editor's
Exit button leads back to `return` (by default, the page showing the link). Override
`elementorUrl()` on the model to point the editor's "view page" links at your public page.

Define who may use it; without these gates everything answers 403:

```php
Gate::define('edit-elementor', fn (User $user) => $user->is_admin);
Gate::define('manage-elementor', fn (User $user) => $user->is_admin);          // global class cleanup, site settings
Gate::define('elementor-unfiltered-html', fn (User $user) => $user->is_admin); // raw HTML and scripts
```

Generated CSS is written to the public disk, so run `php artisan storage:link`.
The prefix and middleware are set in `config/elementor.php`; add `auth` to the middleware if
guests should be sent to your login page. The interface is English.

The media library takes JPEG, PNG, GIF, WebP and AVIF images up to `upload_max_kb` (8 MB by default;
PHP's `upload_max_filesize` and `post_max_size` also apply). Files go to the public disk under
`elementor/uploads`. Smaller sizes are made with PHP's `gd` extension. SVG, video and in-editor
cropping are not supported. Deleting an image does not remove it from pages that show it.

## Generate a CRUD

```
php artisan elementor:make-crud Post
php artisan migrate
```

A model, migration, controller, views and routes, with the page content designed in Elementor.
See "Generate a CRUD with the page builder" in [INSTALL.md](INSTALL.md).

## Your own widgets

```
php artisan elementor:make-widget LatestPosts
```

This creates `app/Elementor/Widgets/LatestPosts.php` and `resources/views/elementor/latest-posts.blade.php`.
Register it in a service provider:

```php
public function boot(): void
{
    \LaravElementor\Elementor::widgets([\App\Elementor\Widgets\LatestPosts::class]);
}
```

Widgets are ordinary Elementor widgets, so Elementor's widget documentation applies. They appear
first in the editor's panel under your app's name. Settings are typed by editors: print them with
`{{ }}`. Do not add constructor arguments, as Elementor creates widgets itself; use `app()` inside
`render()`. Changing `get_name()` later hides widgets already placed on pages.

## Use

Publish the browser files once, and again after rebuilding them:

```
php artisan vendor:publish --tag=elementor-assets --force
```

Create the tables with `php artisan migrate`, then give a model page builder content:

```php
use LaravElementor\Documents\HasElementor;

class Page extends Model
{
    use HasElementor;
}

$page->saveElementor($elements);   // through Elementor's Document::save()
$page->elementorElements();
```

```blade
<x-elementor::render :for="$page" />
```

Saving from your own code is allowed. Who else may edit is decided by two gates you define:
`edit-elementor`, and `elementor-unfiltered-html` for raw HTML and scripts. Without the second,
scripts are stripped on save.

You can also pass content you hold yourself (`_elementor_data`, as JSON or an array):

```blade
<x-elementor::render :elements="$page->content" />
```

The stylesheets and scripts are added to `<head>` and before `</body>` automatically.
Content is printed as HTML, including raw HTML widgets, so only render content from people you trust.
Not supported yet: Octane, or several web requests in one PHP process.

Licensed GPL-3.0-or-later. Based on Elementor, (c) Elementor.com, GPLv3.
