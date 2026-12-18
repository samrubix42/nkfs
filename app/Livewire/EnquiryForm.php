<?php

namespace App\Livewire;

use App\Models\Enquiry;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Free-counselling enquiry form.
 *
 * variant "page"  - full three-step form used on the home and contact pages
 * variant "modal" - compact form used inside the pop-up
 */
class EnquiryForm extends Component
{
    public string $variant = 'page';

    public string $title = 'Book your free counselling';

    public string $subtitle = 'Share a few details and an advisor will call you back within one working day.';

    public string $first_name = '';

    public string $last_name = '';

    public string $email = '';

    public string $phone = '';

    public string $profile = '';

    public string $location = '';

    public string $message = '';

    public bool $sent = false;

    protected function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'max:80'],
            'last_name' => ['nullable', 'string', 'max:80'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'string', 'regex:/^[0-9+\-\s]{7,20}$/'],
            'profile' => ['nullable', Rule::in(config('site.profiles'))],
            'location' => ['nullable', 'string', 'max:120'],
            'message' => ['nullable', 'string', 'max:2000'],
        ];
    }

    protected function messages(): array
    {
        return [
            'first_name.required' => 'Please enter your name.',
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'phone.required' => 'Please enter your mobile number.',
            'phone.regex' => 'Please enter a valid mobile number (digits only).',
        ];
    }

    /** Validate each field as soon as the visitor leaves it. */
    public function updated(string $property): void
    {
        if (array_key_exists($property, $this->rules())) {
            $this->validateOnly($property);
        }
    }

    public function submit(): void
    {
        $validated = $this->validate();

        Enquiry::create(array_map(fn ($value) => $value === '' ? null : $value, $validated));

        $this->reset('first_name', 'last_name', 'email', 'phone', 'profile', 'location', 'message');
        $this->sent = true;
    }

    public function startOver(): void
    {
        $this->sent = false;
    }

    public function render(): View
    {
        return view($this->variant === 'modal' ? 'livewire.enquiry-form-modal' : 'livewire.enquiry-form');
    }
}
