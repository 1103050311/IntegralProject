<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class card_practica extends Component
{

    public $practica;
    public $nombre;
    public $img;

    public $route;
    public $alt;
    /**
     * Create a new component instance.
     */
    public function __construct($practica, $nombre, $img, $route, $alt = 'Image')
    {
        $this->practica = $practica;
        $this->nombre = $nombre;
        $this->img = $img;
        $this->route = $route;
        $this->alt = $alt;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.card-practica');
    }
}
