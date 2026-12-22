<?php

use App\Models\Testimonial;
use Livewire\Component;

new class extends Component
{
    public function with(): array
    {
        return [
            'testimonials' => Testimonial::active()->ordered()->get(),
        ];
    }
};
