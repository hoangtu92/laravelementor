<?php

namespace LaravElementor\View\Components;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;
use Illuminate\View\Component;

/**
 * A link to the editor for a model using HasElementor. Shown only to people who may edit.
 *
 * <x-elementor::builder :for="$page" />
 * <x-elementor::builder :for="$page" return="/admin/pages" class="btn">Design</x-elementor::builder>
 *
 * `return` is where the editor's exit button leads; by default, the page showing the link.
 */
class Builder extends Component
{
    public function __construct(public Model $for, public ?string $return = null) {}

    public function shouldRender(): bool
    {
        return $this->for->exists && Gate::allows('edit-elementor');
    }

    public function render()
    {
        // Signed, so visitors cannot open other records or choose where "exit" leads.
        $url = URL::signedRoute('elementor.open', [
            'type' => $this->for->getMorphClass(),
            'id' => (string) $this->for->getKey(),
            'return' => $this->return ?? request()->fullUrl(),
        ], absolute: false);

        return view('elementor::builder', ['url' => url($url)]);
    }
}
