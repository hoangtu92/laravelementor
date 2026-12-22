# Installing Laravelementor

Elementor's editor and renderer inside a Laravel application. This folder is the built package:
installing it needs no Node and no build step. WordPress is not required.

## Requirements

- PHP 8.2 or newer, with `fileinfo`, a PDO driver, and `gd` (for smaller image sizes)
- Laravel 11, 12 or 13 (tested on 13 with PHP 8.6)
- A database. Tested on SQLite; MySQL has not been tried.
- A way for users to sign in (any Laravel authentication)

## 1. Add the package

Copy this folder somewhere your application can reach, for example `packages/laravelementor`
inside the application. Then, in the application folder:

```bash
composer config repositories.laravelementor path packages/laravelementor
composer require "laravelementor/laravelementor:*@dev"
```

Composer links to the folder rather than copying it, so keep it in place and commit it with your
application, or deploy it alongside.

## 2. Add one line to two files

Laravel and WordPress both define a function named `__`. The package's version handles both, and
must load first. Put this line **above** `require ... vendor/autoload.php`.

In `artisan`:

```php
require __DIR__.'/vendor/laravelementor/laravelementor/laravel/src/Bootstrap/i18n.php';
```

In `public/index.php`:

```php
require __DIR__.'/../vendor/laravelementor/laravelementor/laravel/src/Bootstrap/i18n.php';
```

Without it, Elementor stops with a message saying so.

## 3. Database, files and storage

```bash
php artisan migrate
php artisan vendor:publish --tag=elementor-assets
php artisan storage:link
php artisan elementor:boot
```

The last command should print `Elementor 4.4.4 booted`.

## 4. Say who may edit

Without these gates the editor answers 403. In a service provider's `boot()`:

```php
use App\Models\User;
use Illuminate\Support\Facades\Gate;

Gate::define('edit-elementor', fn (User $user) => $user->is_admin);
Gate::define('manage-elementor', fn (User $user) => $user->is_admin);          // site-wide settings
Gate::define('elementor-unfiltered-html', fn (User $user) => $user->is_admin); // raw HTML and scripts
```

Replace `is_admin` with your own rule. One rule covers every page: there is no per-record check.

## 5. Give a model page builder content

```php
use LaravElementor\Documents\HasElementor;

class Page extends Model
{
    use HasElementor;

    // Optional: where the editor's "view page" links lead.
    public function elementorUrl(): ?string
    {
        return url("/pages/{$this->id}");
    }
}
```

On the public page:

```blade
<x-elementor::render :for="$page" />
```

On an admin screen (not the public page), a link to the editor:

```blade
<x-elementor::builder :for="$page" />
```

Your layout needs `<head>` and `</body>`: the stylesheets and scripts are added there automatically.

## Generate a CRUD with the page builder

```bash
php artisan elementor:make-crud Post
php artisan migrate
```

This needs the gates from step 4. Sign in and open `/admin/posts`: create a post, press
**Design with Elementor**, publish, and see it at `/posts/{slug}`.

It creates, for the name you give (`Post` here):

| File | What it is |
| --- | --- |
| `app/Models/Post.php` | Model with `HasElementor`: `title`, `slug`, `published` |
| `database/migrations/..._create_posts_table.php` | Its table |
| `app/Http/Controllers/PostController.php` | List, create, edit, delete and the public page |
| `resources/views/posts/` | `layout`, `index`, `create`, `edit`, `_form`, `show` |
| `routes/web.php` (added at the end) | `/admin/posts` behind `can:edit-elementor`, and public `/posts/{slug}` |

Unpublished records give visitors a 404; editors can still view them. Deleting a record deletes its
page builder content. The page content is designed in Elementor, so the form has no body field.

The files are yours to change. The views are plain HTML with no CSS framework: to use your own
layout, change the `@extends` line, and keep `<head>` and `</body>` in it. The command stops without
writing anything if a file already exists; `--force` overwrites them, including your changes. To add
fields, edit the migration before you run it, the model's `$fillable`, the controller's `validated()`
and `_form.blade.php`.

## Your own widgets

```bash
php artisan elementor:make-widget LatestPosts
```

Then, in a service provider's `boot()`:

```php
\LaravElementor\Elementor::widgets([\App\Elementor\Widgets\LatestPosts::class]);
```

## Templates

In the editor, the folder icon opens the library. Save the page or a container as a template, then
insert it on any page, or export and import it as a `.json` file. Templates are shared by everyone
who may edit.

## Settings

`php artisan vendor:publish --tag=elementor-config` creates `config/elementor.php`: the database
connection, the editor's URL prefix (`elementor`) and middleware, and the upload size limit (8 MB).
PHP's `upload_max_filesize` and `post_max_size` also limit uploads.

## Updating

Replace the folder with the new build, then:

```bash
composer update laravelementor/laravelementor
php artisan migrate
php artisan vendor:publish --tag=elementor-assets --force
```

## Limits

- One request per PHP process: Laravel Octane is not supported.
- Images only (JPEG, PNG, GIF, WebP, AVIF). No SVG or video uploads.
- No revisions yet. The editor is in English.
- Templates are your own saved ones. Elementor's hosted block and page library is not included, and
  importing a template keeps image addresses rather than copying the images.
- Saved content is printed as HTML, so only give edit access to people you trust.

## License

GPL-3.0, as Elementor is. Files copied from WordPress are GPL-2.0 or later.
