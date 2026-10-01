<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class AppConfig extends Model
{
    use HasFactory;

    protected $table = 'app_configs';

    protected $fillable = [
        'key',
        'value',
        'group',
        'type',
        'label',
        'description',
    ];

    /**
     * Get a setting by key with optional default value.
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        return Cache::remember("app_config_{$key}", 86400, function () use ($key, $default) {
            $config = static::where('key', $key)->first();
            if (!$config) {
                return $default;
            }

            return match ($config->type) {
                'boolean' => filter_var($config->value, FILTER_VALIDATE_BOOLEAN),
                'integer' => (int) $config->value,
                'json'    => json_decode($config->value, true),
                default   => $config->value,
            };
        });
    }

    /**
     * Set / update a setting by key.
     */
    public static function set(string $key, mixed $value, string $group = 'general', string $type = 'string', ?string $label = null): static
    {
        $serializedValue = is_array($value) ? json_encode($value) : (string) $value;

        $config = static::updateOrCreate(
            ['key' => $key],
            [
                'value' => $serializedValue,
                'group' => $group,
                'type' => $type,
                'label' => $label ?? ucwords(str_replace('_', ' ', $key)),
            ]
        );

        Cache::forget("app_config_{$key}");
        Cache::forget("app_config_group_{$group}");

        return $config;
    }

    /**
     * Get all settings in a specific group.
     */
    public static function getGroup(string $group): array
    {
        return Cache::remember("app_config_group_{$group}", 86400, function () use ($group) {
            return static::where('group', $group)->pluck('value', 'key')->toArray();
        });
    }
}
