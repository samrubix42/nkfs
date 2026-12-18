<?php

namespace Tests\Feature;

use App\Livewire\EnquiryForm;
use App\Livewire\PartnerForm;
use App\Models\Enquiry;
use App\Models\PartnerRequest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class SiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_home_page_renders(): void
    {
        $this->get(route('home'))->assertOk()->assertSee(config('site.name'));
    }

    #[TestWith(['/about-us'])]
    #[TestWith(['/core-services'])]
    #[TestWith(['/consultancy-services'])]
    #[TestWith(['/knowledge-center'])]
    #[TestWith(['/compliance'])]
    #[TestWith(['/partner-with-us'])]
    #[TestWith(['/contact-us'])]
    public function test_other_pages_are_switched_off_for_now(string $uri): void
    {
        $this->get($uri)->assertNotFound();
    }

    public function test_menu_matches_the_main_site(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSeeInOrder(['Home', 'About', 'Core Services', 'Consultancy Services', 'Knowledge &amp; Workshop', 'Compliance', 'Partner with Us'], false)
            ->assertSee('Financial Health Quiz')
            ->assertSee('Free One Hour Consultation')
            ->assertSee('Loan Against Securities')
            ->assertSee('SME IPO Listing')
            ->assertSee('Grievance Mechanism')
            ->assertSee('MF Login');
    }

    public function test_links_to_switched_off_pages_do_not_break(): void
    {
        $this->assertSame('#', page_url('about'));
        $this->assertSame('#', page_url('services', 'car-home-loan'));
        $this->assertSame(route('home'), page_url('home'));
    }

    public function test_home_page_has_enquiry_form_and_popup(): void
    {
        $this->get(route('home'))
            ->assertSeeLivewire(EnquiryForm::class)
            ->assertSee('Request a Call Back')
            ->assertSee('Questions about your insurance, loans or portfolio?');
    }

    public function test_enquiry_is_stored(): void
    {
        Livewire::test(EnquiryForm::class)
            ->set('first_name', 'Rahul')
            ->set('email', 'rahul@example.com')
            ->set('phone', '9876543210')
            ->set('profile', 'Salaried')
            ->call('submit')
            ->assertHasNoErrors()
            ->assertSet('sent', true)
            ->assertSet('first_name', '')
            ->assertSee('Enquiry received');

        $this->assertDatabaseHas('enquiries', ['email' => 'rahul@example.com', 'profile' => 'Salaried']);
    }

    public function test_popup_enquiry_is_stored(): void
    {
        Livewire::test(EnquiryForm::class, ['variant' => 'modal'])
            ->assertSee('Request a Call Back')
            ->set('first_name', 'Asha')
            ->set('email', 'asha@example.com')
            ->set('phone', '9876543210')
            ->call('submit')
            ->assertHasNoErrors()
            ->assertSee('Enquiry received');

        $this->assertSame(1, Enquiry::count());
    }

    public function test_invalid_enquiry_is_rejected(): void
    {
        Livewire::test(EnquiryForm::class)
            ->set('email', 'not-an-email')
            ->set('profile', 'Hacker')
            ->call('submit')
            ->assertHasErrors(['first_name', 'email', 'phone', 'profile'])
            ->assertSet('sent', false);

        $this->assertSame(0, Enquiry::count());
    }

    public function test_fields_are_validated_as_the_visitor_types(): void
    {
        Livewire::test(EnquiryForm::class)
            ->set('phone', 'abc')
            ->assertHasErrors(['phone' => 'regex'])
            ->assertSee('Please enter a valid mobile number')
            ->set('phone', '9876543210')
            ->assertHasNoErrors('phone');
    }

    public function test_partner_request_is_stored(): void
    {
        Livewire::test(PartnerForm::class)
            ->set('name', 'Asha Gupta')
            ->set('email', 'asha@example.com')
            ->set('phone', '9876543210')
            ->call('submit')
            ->assertHasNoErrors()
            ->assertSee('Request received');

        $this->assertSame(1, PartnerRequest::count());
    }

    public function test_invalid_partner_request_is_rejected(): void
    {
        Livewire::test(PartnerForm::class)
            ->call('submit')
            ->assertHasErrors(['name', 'email', 'phone']);

        $this->assertSame(0, PartnerRequest::count());
    }

    public function test_emoji_is_disabled_in_site_config(): void
    {
        $this->assertFalse(config('site.emoji'));
    }
}
