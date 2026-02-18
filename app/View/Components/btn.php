<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class btn extends Component
{
    public $route;
    public $type;
    public $class;

    /**
     * Create a new component instance.
     */
    public function __construct($route, $type, $class)
    {
        $this->route = $route;
        $this->type = $type;
        $this->class = $class;
        //
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.btn');
    }
}
