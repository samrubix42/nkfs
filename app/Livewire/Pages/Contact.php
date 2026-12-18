<?php

namespace App\Livewire\Pages;

use Illuminate\View\View;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Contact Us')]
class Contact extends Component
{
    public function render(): View
    {
        return view('pages.contact');
    }
}
