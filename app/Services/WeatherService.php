<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WeatherService
{
    /**
     * Fetch current weather at location coordinates (Open-Meteo live API).
     * Live responses are cached for 2 minutes; fallback responses are not cached.
     */
    public function getWeatherAt(float $latitude, float $longitude, string $cacheKey = '', bool $fresh = false): array
    {
        $key = 'biotrace_weather_v2_' . ($cacheKey !== '' ? $cacheKey : md5("{$latitude},{$longitude}"));

        if (! $fresh && Cache::has($key)) {
            return Cache::get($key);
        }

        try {
            $response = Http::timeout(5)->get('https://api.open-meteo.com/v1/forecast', [
                'latitude' => $latitude,
                'longitude' => $longitude,
                'current' => 'temperature_2m,relative_humidity_2m,weather_code,wind_speed_10m',
                'timezone' => 'auto',
            ]);

            if ($response->successful()) {
                $data = $response->json('current') ?? [];
                $code = (int) ($data['weather_code'] ?? 0);
                [$label, $icon] = $this->mapWeatherCode($code);

                $result = [
                    'temperature_celsius' => $data['temperature_2m'] ?? null,
                    'humidity_pct' => $data['relative_humidity_2m'] ?? null,
                    'wind_speed_kmh' => $data['wind_speed_10m'] ?? null,
                    'weather_code' => $code,
                    'condition_label' => $label,
                    'icon_name' => $icon,
                    'updated_at' => now()->timezone('Asia/Jakarta')->format('H:i'),
                    'status' => 'LIVE_SYNCED',
                ];

                Cache::put($key, $result, now()->addMinutes(2));
                return $result;
            }
        } catch (\Throwable $e) {
            Log::warning('Weather API unreachable: ' . $e->getMessage());
        }

        return [
            'temperature_celsius' => 28.5,
            'humidity_pct' => 75,
            'wind_speed_kmh' => 12.0,
            'weather_code' => 2,
            'condition_label' => 'Cerah Berawan',
            'icon_name' => 'cloud-sun',
            'updated_at' => now()->timezone('Asia/Jakarta')->format('H:i'),
            'status' => 'FALLBACK_CACHED',
        ];
    }

    /**
     * Map WMO weather codes to Indonesian labels and Lucide icon names.
     */
    protected function mapWeatherCode(int $code): array
    {
        return match (true) {
            $code === 0 => ['Cerah', 'sun'],
            in_array($code, [1, 2], true) => ['Cerah Berawan', 'cloud-sun'],
            $code === 3 => ['Berawan Tebal', 'cloud'],
            in_array($code, [45, 48], true) => ['Berkabut', 'cloud-fog'],
            in_array($code, [51, 53, 55, 61, 63, 65, 80, 81, 82], true) => ['Hujan', 'cloud-rain'],
            in_array($code, [71, 73, 75, 77, 85, 86], true) => ['Bersalju', 'snowflake'],
            in_array($code, [95, 96, 99], true) => ['Badai Petir', 'cloud-lightning'],
            default => ['Stabil', 'thermometer'],
        };
    }
}
