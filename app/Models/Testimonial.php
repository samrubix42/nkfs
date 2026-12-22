<?php

namespace App\Models;

use Database\Factories\TestimonialFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Testimonial extends Model
{
    /** @use HasFactory<TestimonialFactory> */
    use HasFactory;

    /** @var list<string> */
    protected $fillable = ['name', 'role', 'quote', 'is_active', 'sort_order'];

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
        return $query->orderBy('sort_order')->orderBy('id');
    }

    /**
     * First letter of the name, skipping a title such as "Mr." or "Dr.".
     */
    public function getInitialAttribute(): string
    {
        return (string) Str::of($this->name)->replaceMatches('/^(mr|mrs|ms|dr|shri|smt)\.?\s+/i', '')->substr(0, 1)->upper();
    }
}
