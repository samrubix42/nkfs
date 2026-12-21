<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Throwable;

/**
 * Key / value site settings edited in the admin panel (Admin → Settings).
 * Each key overrides config('site.<key>'), so views keep using config('site.contact.phone') etc.
 */
class Setting extends Model
{
    public const CACHE_KEY = 'site-settings';

    /**
     * Editable settings: key => [group, label, validation rules, input type, optional hint].
     *
     * @var array<string, array{0: string, 1: string, 2: list<string>, 3: string, 4?: string}>
     */
    public const FIELDS = [
        'contact.phone' => ['Contact', 'Phone number', ['required', 'string', 'max:30', 'regex:/^[0-9+()\s-]+$/'], 'tel'],
        'contact.whatsapp_number' => ['Contact', 'WhatsApp number', ['required', 'string', 'max:30', 'regex:/^[0-9+()\s-]+$/'], 'tel'],
        'contact.email' => ['Contact', 'Email', ['required', 'email', 'max:150'], 'email'],
        'contact.support_email' => ['Contact', 'Support email', ['nullable', 'email', 'max:150'], 'email'],
        'contact.support_hours' => ['Contact', 'Support hours', ['nullable', 'string', 'max:100'], 'text'],
        'contact.location' => ['Contact', 'Location', ['nullable', 'string', 'max:200'], 'text'],
        'contact.map' => ['Google Map', 'Google Maps link', ['nullable', 'url', 'max:500'], 'url', 'Used by "Get directions" and the address links. In Google Maps open your place and copy the address bar or Share → Copy link.'],
        'contact.map_embed' => ['Google Map', 'Map embed', ['nullable', 'url', 'max:2000', 'regex:#^https://(www\.)?(google\.com/maps|maps\.google\.com/)#'], 'text', 'The map on the Contact page. In Google Maps choose Share → Embed a map → Copy HTML and paste the whole <iframe> code (or just its src link) here.'],
        'social.facebook' => ['Social links', 'Facebook', ['nullable', 'url', 'max:255'], 'url'],
        'social.instagram' => ['Social links', 'Instagram', ['nullable', 'url', 'max:255'], 'url'],
        'social.x' => ['Social links', 'X (Twitter)', ['nullable', 'url', 'max:255'], 'url'],
        'social.youtube' => ['Social links', 'YouTube', ['nullable', 'url', 'max:255'], 'url'],
        'social.whatsapp' => ['Social links', 'WhatsApp channel', ['nullable', 'url', 'max:255'], 'url'],
    ];

    /** @var list<string> */
    protected $fillable = ['key', 'value'];

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget(self::CACHE_KEY));
        static::deleted(fn () => Cache::forget(self::CACHE_KEY));
    }

    /**
     * Save several settings at once.
     *
     * @param  array<string, string|null>  $values
     */
    public static function put(array $values): void
    {
        foreach ($values as $key => $value) {
            static::updateOrCreate(['key' => $key], ['value' => $value === '' ? null : $value]);
        }
    }

    /**
     * Overlay saved settings onto config('site.*') and refresh the values derived from them.
     * Does nothing while the settings table does not exist yet (fresh install, before migrating).
     */
    public static function applyToConfig(): void
    {
        try {
            $settings = Cache::rememberForever(self::CACHE_KEY, fn () => static::query()->whereNotNull('value')->pluck('value', 'key')->all());
        } catch (Throwable) {
            return;
        }

        foreach ($settings as $key => $value) {
            config(['site.'.$key => $value]);
        }

        $digits = fn (?string $number) => preg_replace('/\D/', '', (string) $number);

        if ($phone = $digits(config('site.contact.phone'))) {
            config(['site.contact.phone_raw' => '+'.$phone]);
        }

        if ($whatsapp = $digits(config('site.contact.whatsapp_number'))) {
            config(['site.contact.whatsapp' => 'https://wa.me/'.(strlen($whatsapp) === 10 ? '91'.$whatsapp : $whatsapp)]);
        }
    }
}
