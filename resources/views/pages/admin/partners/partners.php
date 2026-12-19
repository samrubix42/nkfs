<?php

use App\Livewire\LeadTable;
use App\Models\PartnerRequest;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

new #[Layout('layouts::admin')] #[Title('Partner Requests')] class extends LeadTable
{
    protected function model(): string
    {
        return PartnerRequest::class;
    }

    protected function searchable(): array
    {
        return ['name', 'email', 'phone', 'company'];
    }
};
