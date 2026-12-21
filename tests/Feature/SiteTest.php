<?php

namespace Tests\Feature;

use App\Mail\LeadSubmitted;
use App\Models\Enquiry;
use App\Models\PartnerRequest;
use App\Models\Service;
use Database\Seeders\ServiceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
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
        $this->seed(ServiceSeeder::class);
    }

    public function test_website_is_noindex(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow')
            ->assertSee('<meta name="robots" content="noindex, nofollow">', false);
    }

    public function test_footer_shows_the_office_map(): void
    {
        $this->get(route('about'))
            ->assertOk()
            ->assertSee('<iframe src="'.e(config('site.contact.map_embed')).'"', false);
    }

    public function test_home_page_renders(): void
    {
        $this->get(route('home'))->assertOk()->assertSee(config('site.name'));
    }

    #[TestWith(['/about-us', 'Transparency. Integrity. Growth.'])]
    #[TestWith(['/financial-health-quiz', 'Financial Health Quiz'])]
    #[TestWith(['/compatibility-check', 'What qualities do you look for in your advisor?'])]
    #[TestWith(['/core-services', 'Banking cost optimisation for working capital'])]
    #[TestWith(['/consultancy-services', 'Governance &amp; compliance'])]
    #[TestWith(['/knowledge-center', 'Understanding Goal-Based Financial Planning'])]
    #[TestWith(['/compliance', 'Client queries &amp; complaints'])]
    #[TestWith(['/partner-with-us', 'Become a partner'])]
    #[TestWith(['/contact-us', 'Get in Touch'])]
    #[TestWith(['/news', 'Stay ahead of what changes your money'])]
    #[TestWith(['/videos', 'Watch our explainer videos'])]
    public function test_inner_pages_render(string $uri, string $text): void
    {
        $this->get($uri)->assertOk()->assertSee($text, false);
    }

    public function test_every_service_detail_page_renders(): void
    {
        foreach (Service::all() as $service) {
            $this->get($service->url())->assertOk()
                ->assertSee(e($service->title), false)
                ->assertSee($service->content, false);
        }
    }

    public function test_unknown_or_wrong_group_service_is_not_found(): void
    {
        $this->get('/core-services/does-not-exist')->assertNotFound();
        $this->get('/core-services/retirement')->assertNotFound();
        $this->get('/consultancy-services/car-home-loan')->assertNotFound();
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

    public function test_contact_page_matches_live_details_and_has_map(): void
    {
        $this->get(route('contact'))
            ->assertOk()
            ->assertSee(config('site.contact.phone'))
            ->assertSee(config('site.contact.email'))
            ->assertSee('Have general questions?')
            ->assertSee('<iframe src="'.e(config('site.contact.map_embed')).'"', false);
    }

    public function test_header_menu_uses_spa_navigation(): void
    {
        $html = $this->get(route('home'))->getContent();

        foreach (['about', 'services', 'consultancy', 'knowledge', 'news', 'videos', 'compliance', 'partner'] as $route) {
            $this->assertMatchesRegularExpression('#<a href="'.preg_quote(route($route), '#').'"[^>]*wire:navigate#', $html, "Menu link to {$route} should use wire:navigate");
        }
    }

    public function test_menu_links_to_service_detail_pages(): void
    {
        $this->assertSame(route('services.show', 'car-home-loan'), service_url('car-home-loan'));
        $this->assertSame(route('consultancy.show', 'retirement'), service_url('retirement'));
        $this->get(route('home'))->assertSee(route('consultancy.show', 'sme-ipo-listing'));
    }

    public function test_home_page_has_enquiry_form_and_popup(): void
    {
        $this->get(route('home'))
            ->assertSeeLivewire('enquiry-form')
            ->assertSee('Request a Call Back')
            ->assertSee('Questions about your insurance, loans or portfolio?');
    }

    public function test_enquiry_is_stored(): void
    {
        Livewire::test('enquiry-form')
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
        Livewire::test('enquiry-form', ['variant' => 'modal'])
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
        Livewire::test('enquiry-form')
            ->set('email', 'not-an-email')
            ->set('profile', 'Hacker')
            ->call('submit')
            ->assertHasErrors(['first_name', 'email', 'phone', 'profile'])
            ->assertSet('sent', false);

        $this->assertSame(0, Enquiry::count());
    }

    public function test_fields_are_validated_as_the_visitor_types(): void
    {
        Livewire::test('enquiry-form')
            ->set('phone', 'abc')
            ->assertHasErrors(['phone' => 'regex'])
            ->assertSee('Please enter a valid mobile number')
            ->set('phone', '9876543210')
            ->assertHasNoErrors('phone');
    }

    public function test_partner_request_is_stored(): void
    {
        Livewire::test('partner-form')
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
        Livewire::test('partner-form')
            ->set('email', 'not-an-email')
            ->call('submit')
            ->assertHasErrors(['name', 'email', 'phone']);

        $this->assertSame(0, PartnerRequest::count());
    }

    public function test_enquiry_is_emailed_to_the_contact_address(): void
    {
        Mail::fake();
        config(['site.contact_mail' => 'owner@example.com']);

        Livewire::test('enquiry-form')
            ->set('first_name', 'Rahul')
            ->set('email', 'rahul@example.com')
            ->set('phone', '9876543210')
            ->set('message', 'Need a home loan')
            ->call('submit')
            ->assertHasNoErrors();

        Mail::assertSent(LeadSubmitted::class, function (LeadSubmitted $mail) {
            return $mail->hasTo('owner@example.com')
                && $mail->hasReplyTo('rahul@example.com')
                && $mail->hasSubject('New enquiry: Rahul');
        });
        Mail::assertSentCount(1);
    }

    public function test_enquiry_email_lists_the_submitted_details(): void
    {
        $enquiry = Enquiry::factory()->create(['first_name' => 'Rahul', 'last_name' => null, 'email' => null, 'phone' => '9876543210', 'message' => 'Need a home loan']);

        (new LeadSubmitted($enquiry))
            ->assertSeeInHtml('9876543210')
            ->assertSeeInHtml('Need a home loan')
            ->assertSeeInHtml(route('admin.enquiries', ['view' => $enquiry->id]));
    }

    public function test_email_is_optional_on_both_forms(): void
    {
        Mail::fake();
        config(['site.contact_mail' => 'owner@example.com']);

        Livewire::test('enquiry-form')->set('first_name', 'Asha')->set('phone', '9876543210')->call('submit')->assertHasNoErrors();
        Livewire::test('partner-form')->set('name', 'Asha Gupta')->set('phone', '9876543210')->call('submit')->assertHasNoErrors();

        $this->assertDatabaseHas('enquiries', ['first_name' => 'Asha', 'email' => null]);
        $this->assertDatabaseHas('partner_requests', ['name' => 'Asha Gupta', 'email' => null]);
        Mail::assertSent(LeadSubmitted::class, fn (LeadSubmitted $mail) => $mail->hasSubject('New partner request: Asha Gupta') && $mail->replyTo === []);
        Mail::assertSentCount(2);
    }

    public function test_no_email_is_sent_without_a_contact_address(): void
    {
        Mail::fake();
        config(['site.contact_mail' => null]);

        Livewire::test('partner-form')->set('name', 'Asha Gupta')->set('phone', '9876543210')->call('submit')->assertHasNoErrors();

        Mail::assertNothingSent();
        $this->assertSame(1, PartnerRequest::count());
    }

    public function test_mail_failure_still_saves_the_enquiry(): void
    {
        config(['site.contact_mail' => 'owner@example.com']);
        Mail::shouldReceive('to')->andThrow(new \RuntimeException('SMTP down'));

        Livewire::test('enquiry-form')
            ->set('first_name', 'Rahul')
            ->set('phone', '9876543210')
            ->call('submit')
            ->assertSee('Enquiry received');

        $this->assertSame(1, Enquiry::count());
    }

    public function test_emoji_is_disabled_in_site_config(): void
    {
        $this->assertFalse(config('site.emoji'));
    }
}
