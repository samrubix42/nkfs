<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class ServiceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->actingAs(User::factory()->admin()->create());
    }

    public function test_non_admin_cannot_open_services_admin(): void
    {
        $this->actingAs(User::factory()->create());
        $service = Service::factory()->create();

        $this->get(route('admin.services'))->assertForbidden();
        $this->get(route('admin.services.create'))->assertForbidden();
        $this->get(route('admin.services.edit', $service))->assertForbidden();
    }

    public function test_service_pages_render(): void
    {
        $service = Service::factory()->create(['title' => 'Listed Service']);

        $this->get(route('admin.services'))->assertOk()->assertSee('Listed Service');
        $this->get(route('admin.services.create'))->assertOk()->assertSee('New service')->assertSee('tinymce/tinymce.min.js');
        $this->get(route('admin.services.edit', $service))->assertOk()->assertSee('Edit service');
        $this->get('/admin/services/999/edit')->assertNotFound();
    }

    public function test_admin_can_create_a_service(): void
    {
        Storage::fake('public');

        Livewire::test('pages::admin.service-form')
            ->set('type', 'consultancy')
            ->set('title', 'Tax Planning Help')
            ->assertSet('slug', 'tax-planning-help')
            ->set('excerpt', 'Plan your taxes.')
            ->set('content', '<h2>Overview</h2><p>Long copy</p>')
            ->set('meta_title', 'Tax Planning | NKFS')
            ->set('meta_description', 'Expert tax planning.')
            ->set('image', UploadedFile::fake()->image('tax.jpg'))
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('admin.services'));

        $service = Service::firstWhere('slug', 'tax-planning-help');
        $this->assertSame('consultancy', $service->type);
        $this->assertSame('<h2>Overview</h2><p>Long copy</p>', $service->content);
        $this->assertTrue($service->is_active);
        Storage::disk('public')->assertExists($service->image);

        $this->get(route('consultancy.show', 'tax-planning-help'))
            ->assertOk()
            ->assertSee('<h2>Overview</h2><p>Long copy</p>', false)
            ->assertSee('<title>Tax Planning | NKFS', false)
            ->assertSee('<meta name="description" content="Expert tax planning.">', false);
    }

    public function test_required_fields_are_validated(): void
    {
        Livewire::test('pages::admin.service-form')
            ->set('title', '')
            ->set('slug', '')
            ->set('type', 'other')
            ->call('save')
            ->assertHasErrors(['title' => 'required', 'slug' => 'required', 'type' => 'in']);

        $this->assertDatabaseCount('services', 0);
    }

    public function test_slug_must_be_unique(): void
    {
        Service::factory()->create(['slug' => 'taken']);

        Livewire::test('pages::admin.service-form')
            ->set('title', 'Another')
            ->set('slug', 'taken')
            ->call('save')
            ->assertHasErrors(['slug' => 'unique']);
    }

    public function test_admin_can_edit_a_service_and_keep_its_slug(): void
    {
        $service = Service::factory()->create(['title' => 'Old', 'slug' => 'old-slug']);

        Livewire::test('pages::admin.service-form', ['service' => $service])
            ->assertSet('title', 'Old')
            ->set('title', 'New title')
            ->assertSet('slug', 'old-slug')
            ->set('is_active', false)
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('admin.services'));

        $service->refresh();
        $this->assertSame('New title', $service->title);
        $this->assertFalse($service->is_active);
    }

    public function test_admin_can_toggle_a_service(): void
    {
        $service = Service::factory()->create();

        Livewire::test('pages::admin.services')->call('toggleActive', $service->id);

        $this->assertFalse($service->fresh()->is_active);
    }

    public function test_delete_from_the_list_waits_for_confirmation(): void
    {
        Storage::fake('public');
        $image = UploadedFile::fake()->image('a.jpg')->store('services', 'public');
        $service = Service::factory()->create(['title' => 'Doomed', 'image' => $image]);

        $component = Livewire::test('pages::admin.services')
            ->call('confirmDelete', $service->id)
            ->assertSee('Delete this service?');
        $this->assertModelExists($service);

        $component->call('cancelDelete')->assertDontSee('Delete this service?');
        $this->assertModelExists($service);

        $component->call('confirmDelete', $service->id)->call('delete');
        $this->assertModelMissing($service);
        Storage::disk('public')->assertMissing($image);
    }

    public function test_delete_from_the_edit_page_waits_for_confirmation(): void
    {
        $service = Service::factory()->create();

        Livewire::test('pages::admin.service-form', ['service' => $service])
            ->assertDontSee('Delete this service?')
            ->set('confirmingDelete', true)
            ->assertSee('Delete this service?')
            ->call('delete')
            ->assertRedirect(route('admin.services'));

        $this->assertModelMissing($service);
    }

    public function test_editor_image_upload_returns_its_url(): void
    {
        Storage::fake('public');

        $response = $this->postJson(route('admin.editor.images'), ['file' => UploadedFile::fake()->image('photo.png')])->assertOk();

        $path = str_replace(Storage::disk('public')->url(''), '', $response->json('location'));
        Storage::disk('public')->assertExists($path);
        $this->assertStringStartsWith('editor/', $path);
    }

    public function test_editor_upload_rejects_non_images(): void
    {
        Storage::fake('public');

        $this->postJson(route('admin.editor.images'), ['file' => UploadedFile::fake()->create('script.php', 10, 'text/x-php')])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('file');
    }

    public function test_editor_upload_requires_an_admin(): void
    {
        $this->actingAs(User::factory()->create())
            ->postJson(route('admin.editor.images'), ['file' => UploadedFile::fake()->image('photo.png')])
            ->assertForbidden();
    }

    public function test_hidden_or_wrong_type_service_is_not_found(): void
    {
        $hidden = Service::factory()->inactive()->create();
        $core = Service::factory()->create();

        $this->get(route('services.show', $hidden->slug))->assertNotFound();
        $this->get(route('consultancy.show', $core->slug))->assertNotFound();
        $this->get(route('services.show', $core->slug))->assertOk();
    }

    public function test_hidden_services_are_left_out_of_listing_and_menu(): void
    {
        Service::factory()->create(['title' => 'Visible Service']);
        Service::factory()->inactive()->create(['title' => 'Secret Service']);

        $this->get(route('services'))->assertOk()->assertSee('Visible Service')->assertDontSee('Secret Service');
    }

    public function test_title_and_excerpt_are_escaped_on_the_website(): void
    {
        $service = Service::factory()->create(['title' => 'Loans <script>alert(1)</script>', 'excerpt' => '<b>bold</b>']);

        $this->get($service->url())
            ->assertOk()
            ->assertSee('Loans &lt;script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertDontSee('<b>bold</b>', false);
    }
}
