<?php

namespace App\Modules\Admin\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

class SettingsService
{
    const CACHE_KEY = 'mangrove_settings';

    /**
     * Ambil semua settings (kecuali yang is_secret).
     */
    public function getAll(bool $includeSecrets = false): array
    {
        return Cache::rememberForever(self::CACHE_KEY, function () use ($includeSecrets) {
            $query = Setting::query();
            if (!$includeSecrets) {
                $query->where('is_secret', false);
            }
            return $query->get()->pluck('value', 'key')->toArray();
        });
    }

    public function get(string $key, $default = null)
    {
        $settings = $this->getAll();
        return $settings[$key] ?? $default;
    }

    public function set(string $key, $value, int $userId, bool $isSecret = false): Setting
    {
        $setting = Setting::updateOrCreate(
            ['key' => $key],
            ['value' => $value, 'is_secret' => $isSecret, 'updated_by' => $userId]
        );

        // Hapus cache agar data terbaru terbaca
        Cache::forget(self::CACHE_KEY);

        return $setting;
    }
}