<?php

namespace Tests\Feature;

use App\Models\Testimonial;
use App\Models\User;
use Database\Seeders\TestimonialSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class TestimonialTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->actingAs(User::factory()->admin()->create());
    }

    public function test_non_admin_cannot_open_testimonials_admin(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(route('admin.testimonials'))->assertForbidden();
    }

    public function test_admin_page_lists_testimonials(): void
    {
        Testimonial::factory()->create(['name' => 'Mr. Listed Client']);

        $this->get(route('admin.testimonials'))->assertOk()->assertSee('Mr. Listed Client');
    }

    public function test_admin_can_add_a_testimonial(): void
    {
        Livewire::test('pages::admin.testimonials')
            ->set('name', 'Mr. A. Sharma')
            ->set('role', 'CFO, Acme')
            ->set('quote', 'Great advice.')
            ->call('save')
            ->assertHasNoErrors()
            ->assertSet('name', '');

        $testimonial = Testimonial::sole();
        $this->assertSame('Great advice.', $testimonial->quote);
        $this->assertTrue($testimonial->is_active);
        $this->assertSame('A', $testimonial->initial);
    }

    public function test_required_fields_are_validated(): void
    {
        Livewire::test('pages::admin.testimonials')
            ->set('name', '')
            ->set('quote', '')
            ->call('save')
            ->assertHasErrors(['name' => 'required', 'quote' => 'required']);

        $this->assertDatabaseCount('testimonials', 0);
    }

    public function test_admin_can_edit_toggle_and_delete_a_testimonial(): void
    {
        $testimonial = Testimonial::factory()->create(['name' => 'Old Name']);

        Livewire::test('pages::admin.testimonials')
            ->call('edit', $testimonial->id)
            ->assertSet('name', 'Old Name')
            ->set('name', 'New Name')
            ->call('save')
            ->assertHasNoErrors()
            ->call('toggleActive', $testimonial->id);

        $testimonial->refresh();
        $this->assertSame('New Name', $testimonial->name);
        $this->assertFalse($testimonial->is_active);

        Livewire::test('pages::admin.testimonials')
            ->call('confirmDelete', $testimonial->id)
            ->call('delete');

        $this->assertModelMissing($testimonial);
    }

    public function test_home_page_shows_only_active_testimonials(): void
    {
        Testimonial::factory()->create(['quote' => 'Visible review text']);
        Testimonial::factory()->inactive()->create(['quote' => 'Hidden review text']);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Visible review text')
            ->assertDontSee('Hidden review text');
    }

    public function test_seeder_adds_reviews_without_duplicating_or_overwriting(): void
    {
        $this->seed(TestimonialSeeder::class);
        Testimonial::firstWhere('name', 'Mr. S. Pan')->update(['quote' => 'Edited by admin']);
        $this->seed(TestimonialSeeder::class);

        $this->assertDatabaseCount('testimonials', 3);
        $this->assertSame('Edited by admin', Testimonial::firstWhere('name', 'Mr. S. Pan')->quote);
    }
}
