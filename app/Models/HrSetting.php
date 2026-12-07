<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class HrSetting extends Model
{
    protected $fillable = [
        'key',
        'value',
    ];

    public static function defaults(): array
    {
        return [
            'company_name' => 'Alat Kopi Malang',
            'fingerspot_api_base_url' => 'https://developer.fingerspot.io/api',
            'fingerspot_api_token' => '',
            'fingerspot_cloud_id' => 'C263045107200B2D',
            'fingerspot_webhook_secret' => '',
            'late_tolerance_minutes' => '0',
            'late_penalty_per_minute' => '1000',
            'min_checkout_gap_minutes' => '60',
        ];
    }

    public static function getValue(string $key, mixed $default = null): mixed
    {
        $defaults = static::defaults();
        $fallback = $default ?? ($defaults[$key] ?? null);

        return Cache::remember("hr_setting_{$key}", 300, function () use ($key, $fallback) {
            $record = static::query()->where('key', $key)->first();

            return $record ? $record->value : $fallback;
        });
    }

    public static function setValue(string $key, mixed $value): void
    {
        static::query()->updateOrCreate(
            ['key' => $key],
            ['value' => is_bool($value) ? ($value ? '1' : '0') : (string) ($value ?? '')]
        );

        Cache::forget("hr_setting_{$key}");
    }
}
