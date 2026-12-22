<?php

namespace LaravElementor\Http\Controllers;

use Elementor\Plugin;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use LaravElementor\Bootstrap\Loader;
use LaravElementor\Media\Library;
use LaravElementor\Support\Halt;
use LaravElementor\Support\Warnings;

/**
 * The WordPress endpoints the editor's JavaScript talks to.
 */
class EditorController
{
    public function edit(int $post): Response
    {
        return $this->wordpress(function () use ($post) {
            abort_unless(get_post($post) !== null, 404);

            $_GET['post'] = $_REQUEST['post'] = (string) $post;
            $_GET['action'] = $_REQUEST['action'] = 'elementor';

            ob_start();
            Plugin::$instance->editor->init(false);

            return response(ob_get_clean());
        });
    }

    /** The page inside the editor's iframe. */
    public function preview(Request $request): Response
    {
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
