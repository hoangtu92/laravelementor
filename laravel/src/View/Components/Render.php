<?php

namespace LaravElementor\View\Components;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\HtmlString;
use Illuminate\View\Component;
use LaravElementor\Documents\DocumentStore;
use LaravElementor\Documents\Renderer;

/**
 * <x-elementor::render :for="$page" />            saved content of a model using HasElementor
 * <x-elementor::render :elements="$json" />        content you hold yourself
 */
class Render extends Component
{
    public function __construct(public array|string|null $elements = null, public ?Model $for = null) {}

    public function render()
    {
        // HtmlString, never a plain string: Blade would compile a string as a template,
        // and page content must not be able to run code.
        $renderer = app(Renderer::class);

        if ($this->for === null) {
            return new HtmlString($renderer->block($this->elements));
        }

        $id = app(DocumentStore::class)->postId($this->for);

        return new HtmlString($id === null ? '' : $renderer->post($id));
    }
}
