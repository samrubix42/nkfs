<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Video;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class VideoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->actingAs(User::factory()->admin()->create());
    }

    public function test_non_admin_cannot_open_videos_admin(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(route('admin.videos'))->assertForbidden();
    }

    public function test_admin_can_add_a_video(): void
    {
        Livewire::test('pages::admin.videos')
            ->set('title', 'SIP Basics')
            ->set('link', 'https://youtu.be/dQw4w9WgXcQ?si=abc')
            ->call('save')
            ->assertHasNoErrors()
            ->assertSet('title', '');

        $video = Video::sole();
        $this->assertSame('SIP Basics', $video->title);
        $this->assertTrue($video->is_active);
        $this->assertSame('dQw4w9WgXcQ', $video->youtube_id);
    }

    public function test_link_must_be_a_youtube_video(): void
    {
        Livewire::test('pages::admin.videos')
            ->set('title', '')
            ->set('link', 'https://vimeo.com/123456')
            ->call('save')
            ->assertHasErrors(['title' => 'required', 'link']);

        $this->assertDatabaseCount('videos', 0);
    }

    public function test_admin_can_edit_toggle_and_delete_a_video(): void
    {
        $video = Video::factory()->create(['title' => 'Old title']);

        Livewire::test('pages::admin.videos')
            ->call('edit', $video->id)
            ->assertSet('title', 'Old title')
            ->set('title', 'New title')
            ->call('save')
            ->assertHasNoErrors()
            ->call('toggleActive', $video->id)
            ->call('confirmDelete', $video->id)
            ->call('delete');

        $this->assertModelMissing($video);
    }

    public function test_toggle_switches_a_video_between_active_and_inactive(): void
    {
        $video = Video::factory()->create();

        Livewire::test('pages::admin.videos')->call('toggleActive', $video->id);
        $this->assertFalse($video->fresh()->is_active);

        Livewire::test('pages::admin.videos')->call('toggleActive', $video->id);
        $this->assertTrue($video->fresh()->is_active);
    }

    public function test_videos_page_embeds_only_active_videos(): void
    {
        Video::factory()->create(['title' => 'Live Explainer', 'link' => 'https://www.youtube.com/watch?v=aaaaaaaaaaa']);
        Video::factory()->inactive()->create(['title' => 'Hidden Explainer', 'link' => 'https://www.youtube.com/watch?v=bbbbbbbbbbb']);

        $this->get(route('videos'))
            ->assertOk()
            ->assertSee('Live Explainer')
            ->assertSee('i.ytimg.com/vi/aaaaaaaaaaa/hqdefault.jpg', false)
            ->assertSee('youtube-nocookie.com\/embed\/aaaaaaaaaaa', false)
            ->assertDontSee('Hidden Explainer')
            ->assertDontSee('bbbbbbbbbbb');
    }

    #[TestWith(['https://www.youtube.com/watch?v=dQw4w9WgXcQ&t=10s'])]
    #[TestWith(['https://youtu.be/dQw4w9WgXcQ'])]
    #[TestWith(['https://www.youtube.com/shorts/dQw4w9WgXcQ'])]
    #[TestWith(['https://www.youtube.com/embed/dQw4w9WgXcQ'])]
    #[TestWith(['https://m.youtube.com/watch?feature=share&v=dQw4w9WgXcQ'])]
    public function test_youtube_id_is_read_from_common_link_formats(string $link): void
    {
        $this->assertSame('dQw4w9WgXcQ', Video::youtubeId($link));
    }
}
