<?php

namespace App\Livewire\Pages;

use Illuminate\View\View;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Consultancy Services')]
class Consultancy extends Component
{
    public function render(): View
    {
        return view('pages.consultancy');
    }
}
