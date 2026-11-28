<?php

namespace App\Services;

use Illuminate\Http\Client\Pool;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CurrencyService
{
    /**
     * Fetch live intraday USD-based exchange rates via Yahoo Finance real-time market quotes,
     * with open.er-api.com as fallback. Cached briefly (30 seconds) for live accuracy.
     */
    public function getLiveRates(bool $fresh = false): array
    {
        $cacheKey = 'biotrace_live_fx_rates_v3';

        if (! $fresh && Cache::has($cacheKey)) {
            return Cache::get($cacheKey);
        }

        $meta = [
            'USD' => ['country' => 'Amerika Serikat', 'name' => 'Dolar AS', 'flag' => 'us', 'fallback_usd' => 1.0000],
            'SGD' => ['country' => 'Singapura', 'name' => 'Dolar Singapura', 'flag' => 'sg', 'fallback_usd' => 1.2905],
            'EUR' => ['country' => 'Zona Euro (DE/FR)', 'name' => 'Euro Eropa', 'flag' => 'eu', 'fallback_usd' => 0.9178],
            'GBP' => ['country' => 'Inggris', 'name' => 'Pound Sterling', 'flag' => 'gb', 'fallback_usd' => 0.7663],
            'JPY' => ['country' => 'Jepang', 'name' => 'Yen Jepang', 'flag' => 'jp', 'fallback_usd' => 159.90],
            'AUD' => ['country' => 'Australia', 'name' => 'Dolar Australia', 'flag' => 'au', 'fallback_usd' => 1.5068],
            'CHF' => ['country' => 'Swiss', 'name' => 'Franc Swiss', 'flag' => 'ch', 'fallback_usd' => 0.8410],
            'CNY' => ['country' => 'Tiongkok', 'name' => 'Yuan Tiongkok', 'flag' => 'cn', 'fallback_usd' => 6.6520],
            'MYR' => ['country' => 'Malaysia', 'name' => 'Ringgit Malaysia', 'flag' => 'my', 'fallback_usd' => 4.1310],
            'KRW' => ['country' => 'Korea Selatan', 'name' => 'Won Korea', 'flag' => 'kr', 'fallback_usd' => 1326.5],
            'SAR' => ['country' => 'Arab Saudi', 'name' => 'Riyal Saudi', 'flag' => 'sa', 'fallback_usd' => 3.7527],
            'THB' => ['country' => 'Thailand', 'name' => 'Baht Thailand', 'flag' => 'th', 'fallback_usd' => 33.86],
            'AED' => ['country' => 'Uni Emirat Arab', 'name' => 'Dirham UEA', 'flag' => 'ae', 'fallback_usd' => 3.6725],
            'CAD' => ['country' => 'Kanada', 'name' => 'Dolar Kanada', 'flag' => 'ca', 'fallback_usd' => 1.4260],
            'IDR' => ['country' => 'Indonesia', 'name' => 'Rupiah Indonesia', 'flag' => 'id', 'fallback_usd' => 18390.0],
        ];

        $apiRates = ['USD' => 1.0];
        $source = 'FALLBACK';
        $latestQuoteTs = null;

        // 1. Primary: Real-time intraday interbank rates via Yahoo Finance parallel pool
        try {
            $foreignCodes = array_values(array_filter(array_keys($meta), fn ($c) => $c !== 'USD'));
            $responses = Http::pool(function (Pool $pool) use ($foreignCodes) {
                $reqs = [];
                foreach ($foreignCodes as $c) {
                    $reqs[] = $pool->as($c)
                        ->withHeaders(['User-Agent' => 'Mozilla/5.0'])
                        ->timeout(4)
                        ->get("https://query1.finance.yahoo.com/v8/finance/chart/USD{$c}=X?interval=1m&range=1d");
                }
                return $reqs;
            });

            $liveCount = 0;
            foreach ($foreignCodes as $c) {
                $r = $responses[$c] ?? null;
                if ($r && ! ($r instanceof \Throwable) && $r->successful()) {
                    $metaJson = $r->json('chart.result.0.meta');
                    $price = $metaJson['regularMarketPrice'] ?? null;
                    if (is_numeric($price) && (float) $price > 0) {
                        $apiRates[$c] = (float) $price;
                        $liveCount++;
                        if (isset($metaJson['regularMarketTime'])) {
                            $latestQuoteTs = max($latestQuoteTs ?? 0, (int) $metaJson['regularMarketTime']);
                        }
                    }
                }
            }

            if ($liveCount >= 5) {
                $source = 'LIVE_API';
            }
        } catch (\Throwable $e) {
            Log::warning('Yahoo FX pool error: ' . $e->getMessage());
        }

        // 2. Backup for any missing currency via open.er-api.com
        if (count($apiRates) < count($meta)) {
            try {
                $backup = Http::timeout(4)->get('https://open.er-api.com/v6/latest/USD');
                if ($backup->successful()) {
                    $rates = $backup->json('rates') ?? [];
                    foreach (array_keys($meta) as $c) {
                        if (! isset($apiRates[$c]) && isset($rates[$c])) {
                            $apiRates[$c] = (float) $rates[$c];
                        }
                    }
                    if ($source !== 'LIVE_API' && ! empty($rates)) {
                        $source = 'LIVE_API';
                    }
                }
            } catch (\Throwable $e) {
                Log::warning('Backup FX API error: ' . $e->getMessage());
            }
        }

        $updatedAt = $latestQuoteTs
            ? \Carbon\Carbon::createFromTimestamp($latestQuoteTs)->timezone('Asia/Jakarta')->format('H:i:s')
            : now()->timezone('Asia/Jakarta')->format('H:i:s');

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
                'usd_rate' => round($usdRate, $usdRate >= 100 ? 2 : 4),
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
            Cache::put($cacheKey, $payload, now()->addSeconds(30));
        }

        return $payload;
    }
}
