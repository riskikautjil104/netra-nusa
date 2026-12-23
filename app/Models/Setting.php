<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Throwable;

#[Fillable(['key', 'value', 'group'])]
class Setting extends Model
{
    public const DEFAULTS = [
        'site_name' => 'NETRA NUSA',
        'site_long_name' => 'Network Ekologi Lautra Nusa',
        'timezone' => 'Asia/Jayapura',
        'contact_email' => '',
    ];

    public static function getValue(string $key, ?string $default = null): ?string
    {
        $fallback = $default ?? (self::DEFAULTS[$key] ?? null);

        try {
            $value = Cache::remember(
                "settings.{$key}",
                now()->addMinutes(10),
                fn () => self::query()->where('key', $key)->value('value')
            );

            return $value !== null && $value !== '' ? $value : $fallback;
        } catch (Throwable) {
            return $fallback;
        }
    }

    public static function setValue(string $key, ?string $value, string $group = 'general'): self
    {
        $setting = self::query()->updateOrCreate(
            ['key' => $key],
            ['value' => $value, 'group' => $group]
        );

        Cache::forget("settings.{$key}");

        return $setting;
    }
}
