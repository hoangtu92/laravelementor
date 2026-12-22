<?php

namespace LaravElementor\View\Components;

use Illuminate\Support\HtmlString;
use Illuminate\View\Component;
use LaravElementor\Documents\Renderer;

/**
 * <x-elementor::render :elements="$page->content" />
 */
class Render extends Component
{
    public function __construct(public array|string|null $elements = null) {}

    public function render()
    {
        // HtmlString, never a plain string: Blade would compile a string as a template,
        // and page content must not be able to run code.
        return new HtmlString(app(Renderer::class)->block($this->elements));
    }
}
