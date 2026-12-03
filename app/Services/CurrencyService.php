<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CurrencyService
{
    /**
     * Fetch consistent, live market FX rates from a single fast global feed (FloatRates),
     * supplemented by Frankfurter (ECB) and open.er-api.com so laptop, mobile, and cloud
     * always display identical, up-to-date exchange rates.
     */
    public function getLiveRates(bool $fresh = false): array
    {
        $cacheKey = 'biotrace_live_fx_rates_v4';

        if (! $fresh && Cache::has($cacheKey)) {
            return Cache::get($cacheKey);
        }

        $meta = [
            'USD' => ['country' => 'Amerika Serikat', 'name' => 'Dolar AS', 'flag' => 'us', 'fallback_usd' => 1.0000],
            'SGD' => ['country' => 'Singapura', 'name' => 'Dolar Singapura', 'flag' => 'sg', 'fallback_usd' => 1.2934],
            'EUR' => ['country' => 'Zona Euro (DE/FR)', 'name' => 'Euro Eropa', 'flag' => 'eu', 'fallback_usd' => 0.9207],
            'GBP' => ['country' => 'Inggris', 'name' => 'Pound Sterling', 'flag' => 'gb', 'fallback_usd' => 0.7680],
            'JPY' => ['country' => 'Jepang', 'name' => 'Yen Jepang', 'flag' => 'jp', 'fallback_usd' => 159.90],
            'AUD' => ['country' => 'Australia', 'name' => 'Dolar Australia', 'flag' => 'au', 'fallback_usd' => 1.5090],
            'CHF' => ['country' => 'Swiss', 'name' => 'Franc Swiss', 'flag' => 'ch', 'fallback_usd' => 0.8420],
            'CNY' => ['country' => 'Tiongkok', 'name' => 'Yuan Tiongkok', 'flag' => 'cn', 'fallback_usd' => 6.6600],
            'MYR' => ['country' => 'Malaysia', 'name' => 'Ringgit Malaysia', 'flag' => 'my', 'fallback_usd' => 4.1350],
            'KRW' => ['country' => 'Korea Selatan', 'name' => 'Won Korea', 'flag' => 'kr', 'fallback_usd' => 1328.0],
            'SAR' => ['country' => 'Arab Saudi', 'name' => 'Riyal Saudi', 'flag' => 'sa', 'fallback_usd' => 3.7520],
            'THB' => ['country' => 'Thailand', 'name' => 'Baht Thailand', 'flag' => 'th', 'fallback_usd' => 33.86],
            'AED' => ['country' => 'Uni Emirat Arab', 'name' => 'Dirham UEA', 'flag' => 'ae', 'fallback_usd' => 3.6725],
            'CAD' => ['country' => 'Kanada', 'name' => 'Dolar Kanada', 'flag' => 'ca', 'fallback_usd' => 1.4260],
            'IDR' => ['country' => 'Indonesia', 'name' => 'Rupiah Indonesia', 'flag' => 'id', 'fallback_usd' => 18400.0],
        ];

        $apiRates = ['USD' => 1.0];
        $source = 'FALLBACK';

        // 1. Primary: FloatRates live JSON (single fast global call, matches market IDR ~18,400)
        try {
            $resp = Http::timeout(5)->get('https://www.floatrates.com/daily/usd.json');
            if ($resp->successful()) {
                $json = $resp->json() ?? [];
                foreach (array_keys($meta) as $code) {
                    if ($code === 'USD') {
                        continue;
                    }
                    $lower = strtolower($code);
                    if (isset($json[$lower]['rate']) && is_numeric($json[$lower]['rate'])) {
                        $apiRates[$code] = (float) $json[$lower]['rate'];
                    }
                }
                if (isset($apiRates['IDR'])) {
                    $source = 'LIVE_API';
                }
            }
        } catch (\Throwable $e) {
            Log::warning('FloatRates FX error: ' . $e->getMessage());
        }

        // 2. Backup 1: Frankfurter (ECB) if primary unreachable
        if ($source !== 'LIVE_API') {
            try {
                $ecb = Http::timeout(4)->get('https://api.frankfurter.dev/v1/latest?base=USD');
                if ($ecb->successful()) {
                    $rates = $ecb->json('rates') ?? [];
                    foreach (array_keys($meta) as $code) {
                        if (! isset($apiRates[$code]) && isset($rates[$code])) {
                            $apiRates[$code] = (float) $rates[$code];
                        }
                    }
                    if (isset($apiRates['IDR'])) {
                        $source = 'LIVE_API';
                    }
                }
            } catch (\Throwable $e) {
                Log::warning('Frankfurter FX error: ' . $e->getMessage());
            }
        }

        // 3. Backup 2: open.er-api.com for any remaining missing currencies
        if (count($apiRates) < count($meta)) {
            try {
                $er = Http::timeout(4)->get('https://open.er-api.com/v6/latest/USD');
                if ($er->successful()) {
                    $rates = $er->json('rates') ?? [];
                    foreach (array_keys($meta) as $code) {
                        if (! isset($apiRates[$code]) && isset($rates[$code])) {
                            $apiRates[$code] = (float) $rates[$code];
                        }
                    }
                    if ($source !== 'LIVE_API' && isset($apiRates['IDR'])) {
                        $source = 'LIVE_API';
                    }
                }
            } catch (\Throwable $e) {
                Log::warning('Open ER FX error: ' . $e->getMessage());
            }
        }

        $updatedAt = now()->timezone('Asia/Jakarta')->format('H:i:s');
        $idrPerUsd = (float) ($apiRates['IDR'] ?? $meta['IDR']['fallback_usd']);
        $items = [];

        foreach ($meta as $code => $info) {
            $usdRate = (float) ($apiRates[$code] ?? $info['fallback_usd']);
            $idrValue = $code === 'IDR'
                ? round($idrPerUsd, 2)
                : ($usdRate > 0 ? round($idrPerUsd / $usdRate, 2) : 0);

            $items[] = [
                'code' => $code,
                'country' => $info['country'],
                'name' => $info['name'],
                'flag' => $info['flag'],
                'usd_rate' => round($usdRate, 6),
                'idr_value' => $idrValue,
            ];
        }

        $payload = [
            'source' => $source,
            'updated_at' => $updatedAt,
            'idr_per_usd' => round($idrPerUsd, 2),
            'items' => $items,
        ];

        if ($source === 'LIVE_API') {
            Cache::put($cacheKey, $payload, now()->addSeconds(60));
        }

        return $payload;
    }
}
