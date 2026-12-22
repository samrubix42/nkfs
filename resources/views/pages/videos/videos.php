<?php

use App\Models\Video;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Videos')] class extends Component
{
    public function with(): array
    {
        return [
            'videos' => Video::active()->ordered()->get()->filter(fn (Video $video) => $video->youtube_id),
        ];
    }
};
