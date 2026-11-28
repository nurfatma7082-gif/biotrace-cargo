<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class MedicalNewsService
{
    /**
     * Fetch live global & Indonesian medical news via real-time RSS feeds.
     * Live items are cached briefly (3 minutes) and sorted newest-first.
     */
    public function getGlobalMedicalNews(bool $fresh = false): array
    {
        $cacheKey = 'biotrace_global_medical_news_v2';

        if (! $fresh && Cache::has($cacheKey)) {
            return Cache::get($cacheKey);
        }

        $photos = [
            'images/hero-medical-soft.jpg',
            'images/cryo-pastel.jpg',
            'images/logistics-air-warm.jpg',
            'images/biotech-bright.jpg',
            'images/clinical-specimen-lab.jpg',
        ];

        $curated = [
            [
                'title' => 'Protokol Rantai Dingin Cryogenic -196°C untuk Terapi Sel CAR-T Lintas Negara',
                'summary' => 'Konsorsium rumah sakit rujukan Asia-Eropa memperketat standar sensor nitrogen cair real-time guna menjaga viabilitas sel punca selama transit udara jarak jauh.',
                'source' => 'BioTrace Global Desk',
                'category' => 'Kriogenik & Terapi Sel',
                'published_at' => 'Terkini',
                'timestamp' => now()->subMinutes(15)->timestamp,
                'image' => 'images/cryo-pastel.jpg',
                'url' => route('shipments.index'),
                'is_live' => false,
            ],
            [
                'title' => 'Kargo Udara Farmasi Prioritaskan Koridor Suhu Aktif Jakarta – Singapura – Frankfurt',
                'summary' => 'Maskapai kargo medis bersertifikat IATA CEIV Pharma menambah kapasitas kontainer dry-ice aktif untuk mengantisipasi lonjakan sampel uji klinis fase III.',
                'source' => 'AeroMed Logistics',
                'category' => 'Logistik Udara',
                'published_at' => '1 jam lalu',
                'timestamp' => now()->subHour()->timestamp,
                'image' => 'images/logistics-air-warm.jpg',
                'url' => route('carriers.index'),
                'is_live' => false,
            ],
            [
                'title' => 'Integrasi Telemetri IoT & BPOM Percepat Izin Karantina Spesimen Diagnostik',
                'summary' => 'Pelaporan suhu otomatis dari lab asal hingga rumah sakit penerima memangkas waktu tertahan di bea cukai hingga 40% untuk sampel genomik darurat.',
                'source' => 'Clinical Supply Review',
                'category' => 'Regulasi & Kepatuhan',
                'published_at' => '2 jam lalu',
                'timestamp' => now()->subHours(2)->timestamp,
                'image' => 'images/hero-medical-soft.jpg',
                'url' => route('exceptions.index'),
                'is_live' => false,
            ],
            [
                'title' => 'Inovasi Kemasan Termal Generasi Baru Menahan Suhu -80°C Hingga 96 Jam Non-Stop',
                'summary' => 'Material phase-change terbaru melindungi ekstrak biopsi RNA-Seq dari risiko sublimasi dry-ice saat terjadi penundaan penerbangan akibat cuaca ekstrem.',
                'source' => 'Biotech Cold-Chain',
                'category' => 'Riset Bioteknologi',
                'published_at' => '3 jam lalu',
                'timestamp' => now()->subHours(3)->timestamp,
                'image' => 'images/biotech-bright.jpg',
                'url' => route('locations.index'),
                'is_live' => false,
            ],
        ];

        $liveItems = [];
        $feeds = [
            ['url' => 'https://feeds.bbci.co.uk/news/health/rss.xml', 'source' => 'BBC Health Live', 'category' => 'Kesehatan Global'],
            ['url' => 'https://news.google.com/rss/search?q=kesehatan+medis+vaksin+farmasi+when:14d&hl=id&gl=ID&ceid=ID:id', 'source' => 'Berita Medis ID', 'category' => 'Medis Nasional'],
        ];

        foreach ($feeds as $feed) {
            try {
                $response = Http::timeout(5)->get($feed['url']);
                if ($response->successful()) {
                    $xml = @simplexml_load_string($response->body(), 'SimpleXMLElement', LIBXML_NOCDATA);
                    if ($xml && isset($xml->channel->item)) {
                        $countFromFeed = 0;
                        foreach ($xml->channel->item as $item) {
                            if ($countFromFeed >= 4) {
                                break;
                            }
                            $title = trim((string) $item->title);
                            $desc = trim(strip_tags((string) $item->description));
                            $link = trim((string) $item->link);
                            $pubDate = (string) $item->pubDate;
                            if ($title === '' || $link === '') {
                                continue;
                            }

                            $ts = now()->timestamp;
                            $timeLabel = 'Baru saja';
                            if ($pubDate !== '') {
                                try {
                                    $parsed = Carbon::parse($pubDate)->timezone('Asia/Jakarta');
                                    $ts = $parsed->timestamp;
                                    $timeLabel = $parsed->locale('id')->diffForHumans();
                                } catch (\Throwable) {
                                    $timeLabel = 'Terkini';
                                }
                            }

                            $idx = count($liveItems) % count($photos);
                            $liveItems[] = [
                                'title' => $title,
                                'summary' => Str::limit($desc !== '' ? $desc : 'Laporan kesehatan global langsung dari jaringan berita medis terpercaya.', 145),
                                'source' => $feed['source'],
                                'category' => $feed['category'],
                                'published_at' => $timeLabel,
                                'timestamp' => $ts,
                                'image' => $photos[$idx],
                                'url' => $link,
                                'is_live' => true,
                            ];
                            $countFromFeed++;
                        }
                    }
                }
            } catch (\Throwable $e) {
                Log::warning('News RSS fetch failed (' . $feed['url'] . '): ' . $e->getMessage());
            }
        }

        if (count($liveItems) > 0) {
            usort($liveItems, fn ($a, $b) => ($b['timestamp'] ?? 0) <=> ($a['timestamp'] ?? 0));
            $merged = array_slice(array_merge($liveItems, $curated), 0, 5);
            Cache::put($cacheKey, $merged, now()->addMinutes(3));
            return $merged;
        }

        return $curated;
    }
}
