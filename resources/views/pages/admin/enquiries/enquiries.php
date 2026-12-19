<?php

use App\Livewire\LeadTable;
use App\Models\Enquiry;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

new #[Layout('layouts::admin')] #[Title('Enquiries')] class extends LeadTable
{
    protected function model(): string
    {
        return Enquiry::class;
    }

    protected function searchable(): array
    {
        return ['first_name', 'last_name', 'email', 'phone', 'location'];
    }
};
