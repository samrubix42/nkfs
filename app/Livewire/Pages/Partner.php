<?php

namespace App\Livewire\Pages;

use Illuminate\View\View;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Partner With Us')]
class Partner extends Component
{
    public function render(): View
    {
        return view('pages.partner');
    }
}
