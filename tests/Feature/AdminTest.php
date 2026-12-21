<?php

namespace Tests\Feature;

use App\Models\Enquiry;
use App\Models\PartnerRequest;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.enquiries'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.export', 'enquiries'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.login'))->assertOk()->assertSee('Sign in');
    }

    public function test_admin_can_log_in(): void
    {
        User::factory()->admin()->create(['email' => 'admin@example.com', 'password' => 'secret-pass']);

        Livewire::test('pages::admin.login')
            ->set('email', 'admin@example.com')
            ->set('password', 'secret-pass')
            ->call('login')
            ->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticated();
    }

    public function test_wrong_password_is_rejected(): void
    {
        User::factory()->admin()->create(['email' => 'admin@example.com', 'password' => 'secret-pass']);

        Livewire::test('pages::admin.login')
            ->set('email', 'admin@example.com')
            ->set('password', 'wrong')
            ->call('login')
            ->assertHasErrors('email');

        $this->assertGuest();
    }

    public function test_non_admin_user_cannot_log_in(): void
    {
        User::factory()->create(['email' => 'user@example.com', 'password' => 'secret-pass']);

        Livewire::test('pages::admin.login')
            ->set('email', 'user@example.com')
            ->set('password', 'secret-pass')
            ->call('login')
            ->assertHasErrors('email');

        $this->assertGuest();
    }

    public function test_non_admin_user_cannot_open_admin_pages(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(route('admin.dashboard'))->assertForbidden();
        $this->get(route('admin.export', 'enquiries'))->assertForbidden();
    }

    public function test_admin_seeder_creates_admin_login(): void
    {
        config(['site.admin.email' => 'seeded@example.com', 'site.admin.password' => 'seeded-pass']);

        $this->seed(AdminSeeder::class);

        Livewire::test('pages::admin.login')
            ->set('email', 'seeded@example.com')
            ->set('password', 'seeded-pass')
            ->call('login')
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_admin_pages_render(): void
    {
        Enquiry::factory()->count(3)->create();
        PartnerRequest::factory()->create();
        $this->actingAs(User::factory()->admin()->create());

        $this->get(route('admin.dashboard'))->assertOk()->assertSee('Recent enquiries');
        $this->get(route('admin.enquiries'))->assertOk()->assertSee(Enquiry::first()->email);
        $this->get(route('admin.partners'))->assertOk()->assertSee(PartnerRequest::first()->email);
        $this->get(route('admin.account'))->assertOk()->assertSee('Change password');
    }

    public function test_enquiries_can_be_filtered_updated_and_deleted(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $a = Enquiry::factory()->create(['first_name' => 'Asha', 'email' => 'asha@example.com']);
        $b = Enquiry::factory()->create(['first_name' => 'Ravi', 'email' => 'ravi@example.com', 'status' => 'closed']);

        Livewire::test('pages::admin.enquiries')
            ->set('search', 'asha')
            ->assertSee('asha@example.com')
            ->assertDontSee('ravi@example.com')
            ->set('search', '')
            ->set('status', 'closed')
            ->assertSee('ravi@example.com')
            ->assertDontSee('asha@example.com')
            ->call('open', $a->id)
            ->call('setStatus', $a->id, 'contacted')
            ->set('notes', 'Called, follow up Monday')
            ->call('saveNotes')
            ->call('delete', $b->id);

        $this->assertSame('contacted', $a->fresh()->status);
        $this->assertSame('Called, follow up Monday', $a->fresh()->notes);
        $this->assertModelMissing($b);
    }

    public function test_invalid_status_is_rejected(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $enquiry = Enquiry::factory()->create();

        Livewire::test('pages::admin.enquiries')->call('setStatus', $enquiry->id, 'hacked')->assertStatus(422);

        $this->assertSame('new', $enquiry->fresh()->status);
    }

    public function test_csv_export(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        Enquiry::factory()->create(['email' => 'csv@example.com']);

        $response = $this->get(route('admin.export', 'enquiries'))->assertOk();

        $this->assertStringContainsString('csv@example.com', $response->streamedContent());
    }

    public function test_password_can_be_changed(): void
    {
        $user = User::factory()->admin()->create(['password' => 'old-password']);
        $this->actingAs($user);

        Livewire::test('pages::admin.account')
            ->set('current_password', 'old-password')
            ->set('password', 'new-password-1')
            ->set('password_confirmation', 'new-password-1')
            ->call('savePassword')
            ->assertHasNoErrors();

        $this->assertTrue(\Hash::check('new-password-1', $user->fresh()->password));
    }
}
