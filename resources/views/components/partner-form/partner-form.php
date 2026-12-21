<?php

use App\Mail\LeadSubmitted;
use App\Models\PartnerRequest;
use Livewire\Component;

new class extends Component
{
    public string $name = '';

    public string $email = '';

    public string $phone = '';

    public string $company = '';

    public string $message = '';

    public bool $sent = false;

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['nullable', 'email', 'max:150'],
            'phone' => ['required', 'string', 'regex:/^[0-9+\-\s]{7,20}$/'],
            'company' => ['nullable', 'string', 'max:150'],
            'message' => ['nullable', 'string', 'max:2000'],
        ];
    }

    protected function messages(): array
    {
        return [
            'name.required' => 'Please enter your full name.',
            'email.email' => 'Please enter a valid email address.',
            'phone.required' => 'Please enter your mobile number.',
            'phone.regex' => 'Please enter a valid mobile number (digits only).',
        ];
    }

    public function updated(string $property): void
    {
        if (array_key_exists($property, $this->rules())) {
            $this->validateOnly($property);
        }
    }

    public function submit(): void
    {
        $validated = $this->validate();

        $lead = PartnerRequest::create(array_map(fn ($value) => $value === '' ? null : $value, $validated));

        LeadSubmitted::notify($lead);

        $this->reset('name', 'email', 'phone', 'company', 'message');
        $this->sent = true;
    }

    public function startOver(): void
    {
        $this->sent = false;
    }
};
