<?php

namespace App\View\Components;

use Illuminate\View\Component;

class modalDelete extends Component
{

    public $header;
    public $description;
    public $route;

    public function __construct($header, $description, $route)
    {
        $this->header = $header;
        $this->description = $description;
        $this->route = $route;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.modalDelete');
    }
}
