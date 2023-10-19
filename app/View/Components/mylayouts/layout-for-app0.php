<?php

namespace App\View\Components\mylayouts;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class layout-for-app0 extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.mylayouts.layout-for-app0');
    }
}
