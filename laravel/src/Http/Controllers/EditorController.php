<?php

namespace LaravElementor\Http\Controllers;

use Elementor\Plugin;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use LaravElementor\Bootstrap\Loader;
use LaravElementor\Documents\DocumentStore;
use LaravElementor\Documents\HasElementor;
use LaravElementor\Documents\Renderer;
use LaravElementor\Media\Library;
use LaravElementor\Support\Halt;
use LaravElementor\Support\Warnings;

/**
 * The WordPress endpoints the editor's JavaScript talks to.
 */
class EditorController
{
    /** Target of the signed link <x-elementor::builder> prints. */
    public function open(Request $request, DocumentStore $documents): RedirectResponse
    {
        abort_unless(Gate::allows('edit-elementor'), 403);

        $class = Relation::getMorphedModel((string) $request->query('type')) ?? (string) $request->query('type');
        abort_unless(is_subclass_of($class, Model::class) && in_array(HasElementor::class, class_uses_recursive($class), true), 404);

        $id = $documents->ensure($class::findOrFail($request->query('id')));
        $request->session()->put("elementor.return.{$id}", (string) $request->query('return'));

        return redirect()->route('elementor.edit', $id);
    }

    public function edit(Request $request, int $post, DocumentStore $documents): Response
    {
        return $this->wordpress(function () use ($request, $post, $documents) {
            abort_unless(get_post($post) !== null, 404);

            $this->linkToApp($post, $documents->model($post), $request->session()->get("elementor.return.{$post}"));

            $_GET['post'] = $_REQUEST['post'] = (string) $post;
            $_GET['action'] = $_REQUEST['action'] = 'elementor';

            ob_start();
            Plugin::$instance->editor->init(false);

            return response(ob_get_clean());
        });
    }

    /** The page inside the editor's iframe, or a saved template shown from the library. */
    public function preview(Request $request, Renderer $renderer): Response
    {
        // The editor names its document in `elementor-preview` and fills the empty page itself.
        if (! $request->has('elementor-preview')) {
            return $this->wordpress(function () use ($request, $renderer) {
                $id = (int) $request->query('p');
                abort_unless(get_post($id) !== null, 404);

                $body = $renderer->post($id);
                $assets = $renderer->assets();

                return response('<!doctype html><html><head><meta charset="utf-8">'
                    .'<meta name="viewport" content="width=device-width, initial-scale=1">'
                    .$assets['head'].'</head><body>'.$body.$assets['footer'].'</body></html>');
            }, admin: false);
        }

        return $this->wordpress(function () use ($request) {
            $id = (int) $request->query('p');
            $post = get_post($id);
            abort_unless($post !== null, 404);

            $GLOBALS['post'] = $post;
            $_GET['elementor-preview'] = $_REQUEST['elementor-preview'] = (string) $id;

            // What WordPress's default filters attach to a front-end page.
            add_action('wp_head', 'wp_enqueue_scripts', 1);
            add_action('wp_head', 'wp_print_styles', 8);
            add_action('wp_head', 'wp_print_head_scripts', 9);
            add_action('wp_footer', 'wp_print_footer_scripts', 20);

            ob_start();
            Plugin::$instance->frontend->init();
            do_action('template_redirect');
            ?><!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body class="<?php echo esc_attr(implode(' ', apply_filters('body_class', [], []))); ?>">
<?php echo apply_filters('the_content', ''); ?>
<?php wp_footer(); ?>
</body>
</html>
<?php
            return response(ob_get_clean());
        }, admin: false);
    }

    public function ajax(Request $request): Response
    {
        defined('DOING_AJAX') || define('DOING_AJAX', true);

        return $this->wordpress(function () use ($request) {
            $action = (string) $request->input('action');
            // WordPress's media window reads without a token; other sites cannot read the answer.
            if (! in_array($action, ['query-attachments', 'get-attachment'], true)) {
                $this->checkNonce($request->input('_nonce') ?? $request->input('_wpnonce')
                    ?? $request->input('_ajax_nonce') ?? $request->input('nonce'));
            }

            ob_start();
            do_action("wp_ajax_{$action}");

            // WordPress answers 0 for an unknown action.
            return response(ob_get_clean() ?: '0')->header('Content-Type', 'application/json');
        });
    }

    /** Template export. The only thing admin-ajax answers to a GET, as GETs can be linked to. */
    public function download(Request $request): Response
    {
        abort_unless($request->query('action') === 'elementor_library_direct_actions'
            && $request->query('library_action') === 'export_template', 404);

        return $this->ajax($request);
    }

    /** The media window's uploader. */
    public function upload(Request $request, Library $library): Response
    {
        return $this->wordpress(function () use ($request, $library) {
            $this->checkNonce($request->input('_wpnonce'));

            try {
                $file = $request->file('async-upload') ?? throw new \RuntimeException('No file was received.');
                $id = $library->store($file, (int) $request->input('post_id'));
                $result = ['success' => true, 'data' => wp_prepare_attachment_for_js($id)];
            } catch (\Illuminate\Validation\ValidationException|\RuntimeException $e) {
                $result = ['success' => false, 'data' => [
                    'message' => $e->getMessage(),
                    'filename' => $request->file('async-upload')?->getClientOriginalName() ?? '',
                ]];
            }

            return response(wp_json_encode($result))->header('Content-Type', 'application/json');
        });
    }

    public function rest(Request $request, string $path = ''): Response
    {
        return $this->wordpress(function () use ($request, $path) {
            $this->checkNonce($request->header('X-WP-Nonce') ?? $request->query('_wpnonce'));

            $rest = new \WP_REST_Request($request->header('X-HTTP-Method-Override') ?? $request->method(), '/'.trim($path, '/'));
            $rest->set_query_params($request->query());
            $rest->set_body_params($request->post());
            $rest->set_headers($request->server->all());
            $rest->set_body($request->getContent());

            $result = rest_do_request($rest);
            $data = rest_get_server()->response_to_data($result, $request->has('_embed'));

            return response(wp_json_encode($data), $result->get_status())->header('Content-Type', 'application/json');
        });
    }

    /** Points the editor's exit and "view page" links at the app instead of wp-admin. */
    private function linkToApp(int $post, ?Model $model, ?string $return): void
    {
        $view = $model?->elementorUrl();
        $exit = $return ?: $view ?: url('/');

        foreach (['exit_to_dashboard', 'all_post_type', 'main_dashboard'] as $link) {
            add_filter("elementor/document/urls/{$link}", fn () => $exit);
        }

        add_filter('elementor/document/config', function (array $config, $id) use ($post, $view, $exit) {
            if ((int) $id === $post) {
                $config['urls']['permalink'] = $config['urls']['wp_preview'] = $view ?: $exit;
            }

            return $config;
        }, 100, 2);
    }

    private function wordpress(callable $callback, bool $admin = true): Response
    {
        abort_unless(Gate::allows('edit-elementor'), 403);

        $GLOBALS['laravelementor_admin'] = $admin;

        $level = ob_get_level();

        try {
            return Warnings::logged(function () use ($callback, $admin) {
                Loader::boot();

                // WordPress slashes request input; Elementor unslashes it again.
                foreach (['_GET', '_POST', '_REQUEST'] as $source) {
                    $GLOBALS[$source] = wp_slash($GLOBALS[$source]);
                }

                if ($admin) {
                    do_action('admin_init');
                }

                return $callback();
            });
        } catch (Halt $halt) {
            // Keep what was printed before WordPress would have died.
            $printed = '';

            while (ob_get_level() > $level) {
                $printed = ob_get_clean().$printed;
            }

            return response($printed.$halt->body, $halt->status)
                ->header('Content-Type', str_starts_with($halt->body, '{') ? 'application/json' : 'text/html; charset=UTF-8');
        }
    }

    private function checkNonce(mixed $nonce): void
    {
        abort_unless(is_string($nonce) && wp_verify_nonce($nonce), 403, 'Invalid or expired token.');
    }
}
