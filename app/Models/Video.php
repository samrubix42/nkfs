<?php

namespace App\Models;

use Database\Factories\VideoFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    /** @use HasFactory<VideoFactory> */
    use HasFactory;

    /** @var list<string> */
    protected $fillable = ['title', 'link', 'is_active', 'sort_order'];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->latest('id');
    }

    /**
     * Pull the 11-character video id out of any YouTube link
     * (watch?v=, youtu.be/, shorts/, embed/, live/) or a bare id.
     */
    public static function youtubeId(?string $link): ?string
    {
        $link = trim((string) $link);

        if (preg_match('/^[\w-]{11}$/', $link)) {
            return $link;
        }

        $pattern = '~^(?:https?://)?(?:www\.|m\.)?(?:youtube(?:-nocookie)?\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/|live/|v/)|youtu\.be/)([\w-]{11})(?:[?&#/].*)?$~i';

        return preg_match($pattern, $link, $matches) ? $matches[1] : null;
    }

    public function getYoutubeIdAttribute(): ?string
    {
        return self::youtubeId($this->link);
    }

    public function getEmbedUrlAttribute(): ?string
    {
        return $this->youtube_id ? 'https://www.youtube-nocookie.com/embed/'.$this->youtube_id : null;
    }

    public function getThumbnailUrlAttribute(): ?string
    {
        return $this->youtube_id ? 'https://i.ytimg.com/vi/'.$this->youtube_id.'/hqdefault.jpg' : null;
    }
}
