<?php

namespace App\View\Components;

use Illuminate\View\Component;

class Breadcrumb extends Component
{
    public $title;
    public $li_1;

    public function __construct($title, $li_1)
    {
        $this->title = $title;
        $this->li_1 = $li_1;
    }

    public function render()
    {
        return view('components.breadcrumb');
    }
}