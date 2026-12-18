<?php

namespace App\Livewire\Pages;

use Illuminate\View\View;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Knowledge Centre')]
class Knowledge extends Component
{
    public function render(): View
    {
        return view('pages.knowledge');
    }
}
