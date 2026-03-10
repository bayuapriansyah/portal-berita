<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class FormTag extends Component
{
    /**
     * Create a new component instance.
     */
    public $tagId, $name;
    public function __construct($tagId = null, $name = null)
    {
        $this->tagId = $tagId;
        $this->name = $name;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.form-tag');
    }
}
