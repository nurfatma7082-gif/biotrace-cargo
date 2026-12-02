<?php

namespace App\Services;

use Illuminate\Http\Client\Pool;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WeatherService
{
    /**
     * Fetch current weather at location coordinates (Open-Meteo live API).
     */
    public function getWeatherAt(float $latitude, float $longitude, string $cacheKey = '', bool $fresh = false): array
    {
        $key = 'biotrace_weather_v2_' . ($cacheKey !== '' ? $cacheKey : md5("{$latitude},{$longitude}"));

        if (! $fresh && Cache::has($key)) {
            return Cache::get($key);
        }

        try {
            $response = Http::timeout(2)->get('https://api.open-meteo.com/v1/forecast', [
                'latitude' => $latitude,
                'longitude' => $longitude,
                'current' => 'temperature_2m,relative_humidity_2m,weather_code,wind_speed_10m',
                'timezone' => 'auto',
            ]);

            if ($response->successful()) {
                $result = $this->parseOpenMeteoPayload($response->json('current') ?? []);
                Cache::put($key, $result, now()->addMinutes(5));
                return $result;
            }
        } catch (\Throwable $e) {
            Log::warning('Weather API unreachable: ' . $e->getMessage());
        }

        return $this->fallbackWeather();
    }

    /**
     * Fetch multiple hub cities in parallel using Http::pool for fast page loads.
     */
    public function getMultipleHubs(array $hubs, bool $fresh = false): array
    {
        $results = [];
        $toFetch = [];

        foreach ($hubs as $city => $cfg) {
            $cacheKey = 'biotrace_weather_v2_' . ($cfg['key'] ?? md5("{$cfg['lat']},{$cfg['lng']}"));
            if (! $fresh && Cache::has($cacheKey)) {
                $results[$city] = Cache::get($cacheKey);
            } else {
                $toFetch[$city] = array_merge($cfg, ['cacheKey' => $cacheKey]);
            }
        }

        if (! empty($toFetch)) {
            try {
                $responses = Http::pool(function (Pool $pool) use ($toFetch) {
                    $reqs = [];
                    foreach ($toFetch as $city => $cfg) {
                        $reqs[] = $pool->as($city)->timeout(2)->get('https://api.open-meteo.com/v1/forecast', [
                            'latitude' => $cfg['lat'],
                            'longitude' => $cfg['lng'],
                            'current' => 'temperature_2m,relative_humidity_2m,weather_code,wind_speed_10m',
                            'timezone' => 'auto',
                        ]);
                    }
                    return $reqs;
                });

                foreach ($toFetch as $city => $cfg) {
                    $res = $responses[$city] ?? null;
                    if ($res && ! ($res instanceof \Throwable) && $res->successful()) {
                        $parsed = $this->parseOpenMeteoPayload($res->json('current') ?? []);
                        Cache::put($cfg['cacheKey'], $parsed, now()->addMinutes(5));
                        $results[$city] = $parsed;
                    } else {
                        $results[$city] = $this->fallbackWeather();
                    }
                }
            } catch (\Throwable $e) {
                Log::warning('Weather pool error: ' . $e->getMessage());
                foreach ($toFetch as $city => $cfg) {
                    $results[$city] = $this->fallbackWeather();
                }
            }
        }

        return $results;
    }

    protected function parseOpenMeteoPayload(array $data): array
    {
        $code = (int) ($data['weather_code'] ?? 0);
        [$label, $icon] = $this->mapWeatherCode($code);

        return [
            'temperature_celsius' => $data['temperature_2m'] ?? null,
            'humidity_pct' => $data['relative_humidity_2m'] ?? null,
            'wind_speed_kmh' => $data['wind_speed_10m'] ?? null,
            'weather_code' => $code,
            'condition_label' => $label,
            'icon_name' => $icon,
            'updated_at' => now()->timezone('Asia/Jakarta')->format('H:i'),
            'status' => 'LIVE_SYNCED',
        ];
    }

    protected function fallbackWeather(): array
    {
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
