<?php

namespace App\Models;

use Database\Factories\ServiceFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Service extends Model
{
    /** @use HasFactory<ServiceFactory> */
    use HasFactory;

    /** type => label */
    public const TYPES = [
        'core' => 'Core Services',
        'consultancy' => 'Consultancy Services',
    ];

    /** type => [listing route, detail route] */
    public const ROUTES = [
        'core' => ['services', 'services.show'],
        'consultancy' => ['consultancy', 'consultancy.show'],
    ];

    /** @var list<string> */
    protected $fillable = ['type', 'title', 'slug', 'icon', 'excerpt', 'image', 'content', 'meta_title', 'meta_description', 'is_active', 'sort_order'];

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

    protected static function booted(): void
    {
        static::deleted(function (Service $service) {
            if ($service->image) {
                Storage::disk('public')->delete($service->image);
            }
        });
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOfType(Builder $query, ?string $type): Builder
    {
        return $type ? $query->where('type', $type) : $query;
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('title');
    }

    public function getTypeLabelAttribute(): string
    {
        return self::TYPES[$this->type] ?? ucfirst((string) $this->type);
    }

    /**
     * Uploaded image, else the bundled public/images/services/{slug}.webp, else null.
     */
    public function getImageUrlAttribute(): ?string
    {
        if ($this->image) {
            return Storage::disk('public')->url($this->image);
        }

        return is_file(public_path('images/services/'.$this->slug.'.webp'))
            ? asset('images/services/'.$this->slug.'.webp')
            : null;
    }

    /**
     * Public detail page URL ("#" while that route is switched off).
     */
    public function url(): string
    {
        return page_url(self::ROUTES[$this->type][1] ?? 'services.show', null, ['slug' => $this->slug]);
    }
}
