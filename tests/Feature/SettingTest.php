<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class SettingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_non_admin_cannot_open_settings(): void
    {
        $this->actingAs(User::factory()->create())->get(route('admin.settings'))->assertForbidden();
    }

    public function test_form_starts_with_current_values(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        Livewire::test('pages::admin.settings')
            ->assertSet('values.contact__phone', config('site.contact.phone'))
            ->assertSet('values.contact__email', config('site.contact.email'));
    }

    public function test_saved_settings_are_stored_and_shown_on_the_website(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        Livewire::test('pages::admin.settings')
            ->set('values.contact__phone', '+91 98765 43210')
            ->set('values.contact__whatsapp_number', '9123456789')
            ->set('values.contact__email', 'hello@example.com')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('settings', ['key' => 'contact.phone', 'value' => '+91 98765 43210']);

        Setting::applyToConfig();

        $this->get(route('contact'))
            ->assertOk()
            ->assertSee('+91 98765 43210')
            ->assertSee('tel:+919876543210', false)
            ->assertSee('https://wa.me/919123456789', false)
            ->assertSee('hello@example.com');
    }

    public function test_pasted_google_map_iframe_is_saved_as_its_embed_url(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $src = 'https://www.google.com/maps/embed?pb=!1m18!1m12&amp;hl=en';

        Livewire::test('pages::admin.settings')
            ->set('values.contact__map_embed', '<iframe src="'.$src.'" width="600" height="450" style="border:0;" allowfullscreen=""></iframe>')
            ->set('values.contact__map', 'https://maps.app.goo.gl/abc123')
            ->call('save')
            ->assertHasNoErrors();

        Setting::applyToConfig();

        $this->get(route('contact'))
            ->assertOk()
            ->assertSee('<iframe src="'.e(html_entity_decode($src)).'"', false)
            ->assertSee('https://maps.app.goo.gl/abc123', false);
    }

    public function test_map_embed_must_be_a_google_maps_url(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        Livewire::test('pages::admin.settings')
            ->set('values.contact__map_embed', 'https://evil.example.com/maps')
            ->call('save')
            ->assertHasErrors(['values.contact__map_embed' => 'regex']);

        $this->assertDatabaseCount('settings', 0);
    }

    public function test_invalid_settings_are_rejected(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        Livewire::test('pages::admin.settings')
            ->set('values.contact__phone', 'call me')
            ->set('values.contact__email', 'not-an-email')
            ->set('values.social__facebook', 'facebook')
            ->call('save')
            ->assertHasErrors(['values.contact__phone' => 'regex', 'values.contact__email' => 'email', 'values.social__facebook' => 'url']);

        $this->assertDatabaseCount('settings', 0);
    }
}
