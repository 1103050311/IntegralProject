<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class button extends Component
{

    public $type;
    public $class;
    public $message;
    /**
     * Create a new component instance.
     */
    public function __construct($type = "submit", $class = "btn btn-primary", $message = "Enviar")
    {
        $this->type = $type;
        $this->class = $class;
        $this->message = $message;
    }


    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.button');
    }
}
