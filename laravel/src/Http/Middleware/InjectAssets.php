<?php

namespace LaravElementor\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use LaravElementor\Documents\Renderer;

/**
 * Adds Elementor's stylesheets and scripts to HTML pages that rendered Elementor content.
 * This has to happen after the whole view, when everything used is known.
 */
class InjectAssets
{
    public function __construct(private Renderer $renderer) {}

    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        if (! $this->renderer->hasPendingAssets()
            || ! $response instanceof Response
            || ! str_contains((string) ($response->headers->get('Content-Type') ?? 'text/html'), 'text/html')) {
            return $response;
        }

        ['head' => $head, 'footer' => $footer] = $this->renderer->assets();

        $html = (string) $response->getContent();
        $at = stripos($html, '</head>');
        $html = $at === false ? $head.$html : substr_replace($html, $head, $at, 0);
        $at = strripos($html, '</body>');
        $html = $at === false ? $html.$footer : substr_replace($html, $footer, $at, 0);

        // setContent() replaces the view kept for tests; keep it.
        $original = $response->original;
        $response->setContent($html);
        $response->original = $original;

        return $response;
    }
}
