<?php

namespace App\Livewire\Pages;

use Illuminate\View\View;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Core Services')]
class Services extends Component
{
    public function render(): View
    {
        return view('pages.services');
    }
}
