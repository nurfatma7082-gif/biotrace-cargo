<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Shipment;
use App\Services\CurrencyService;
use App\Services\WeatherService;
use Illuminate\Http\Request;

class TrackingController extends Controller
{
    /**
     * Return live shipment tracking routes, current coordinates, telemetry, and status from SQLite.
     */
    public function latest(Request $request)
    {
        $user = $request->user();

        $shipments = Shipment::with([
            'origin',
            'destination',
            'carrier',
            'items',
            'trackingEvents' => fn ($q) => $q->with('location')->orderBy('event_time', 'asc'),
            'openExceptions',
        ])
            ->when($user && $user->isCustomer(), fn ($q) => $q->where('customer_id', $user->id))
            ->latest()
            ->get();

        $payload = $shipments->map(function (Shipment $s) {
            $events = $s->trackingEvents;
            $latest = $events->last();

            $waypoints = [];
            $nodes = [];

            if ($s->origin && $s->origin->latitude && $s->origin->longitude) {
                $coord = [(float) $s->origin->latitude, (float) $s->origin->longitude];
                $waypoints[] = $coord;
                $nodes[] = [
                    'role' => 'Asal',
                    'name' => $s->origin->facility_name,
                    'city' => $s->origin->city,
                    'lat' => $coord[0],
                    'lng' => $coord[1],
                ];
            }

            foreach ($events as $ev) {
                if ($ev->latitude && $ev->longitude) {
                    $coord = [(float) $ev->latitude, (float) $ev->longitude];
                    if (end($waypoints) !== $coord) {
                        $waypoints[] = $coord;
                    }
                    $nodes[] = [
                        'role' => 'Transit',
                        'name' => $ev->location?->facility_name ?? $ev->event_type,
                        'city' => $ev->location?->city ?? 'Titik Sensor',
                        'lat' => $coord[0],
                        'lng' => $coord[1],
                    ];
                }
            }

            if ($s->destination && $s->destination->latitude && $s->destination->longitude) {
                $destCoord = [(float) $s->destination->latitude, (float) $s->destination->longitude];
                if (end($waypoints) !== $destCoord) {
                    $waypoints[] = $destCoord;
                }
                $nodes[] = [
                    'role' => 'Tujuan',
                    'name' => $s->destination->facility_name,
                    'city' => $s->destination->city,
                    'lat' => $destCoord[0],
                    'lng' => $destCoord[1],
                ];
            }

            $currentLat = $latest?->latitude ? (float) $latest->latitude : ($s->origin?->latitude ? (float) $s->origin->latitude : -6.2);
            $currentLng = $latest?->longitude ? (float) $latest->longitude : ($s->origin?->longitude ? (float) $s->origin->longitude : 106.8);

            return [
                'id' => $s->id,
                'shipment_number' => $s->shipment_number,
                'status' => $s->status,
                'transport_mode' => $s->transport_mode ?? 'air',
                'storage_temp' => $s->storage_temp,
                'is_delayed' => (bool) $s->is_delayed,
                'delay_severity' => $s->delay_severity,
                'specimen' => $s->items->first()?->specimen_type ?? 'Spesimen Klinis',
                'carrier' => $s->carrier?->name ?? 'BioCourier',
                'origin_city' => $s->origin?->city ?? 'Asal',
                'destination_city' => $s->destination?->city ?? 'Tujuan',
                'lat' => $currentLat,
                'lng' => $currentLng,
                'recorded_temp' => $latest?->recorded_temp_celsius,
                'event_type' => $latest?->event_type ?? $s->status,
                'location_name' => $latest?->location?->facility_name ?? ($s->origin?->facility_name ?? 'Transit'),
                'description' => $latest?->description ?? 'Pemantauan rantai dingin aktif.',
                'event_time' => $latest?->event_time?->diffForHumans() ?? 'Baru saja',
                'open_exceptions' => $s->openExceptions->count(),
                'waypoints' => $waypoints,
                'nodes' => $nodes,
                'detail_url' => route('shipments.show', $s),
            ];
        })->values();

        return response()->json($payload);
    }

    /**
     * Real-time telemetry endpoint for top bar FX ticker and hub weather refresh.
     */
    public function telemetry(Request $request, CurrencyService $currencyService, WeatherService $weatherService)
    {
        $fresh = $request->boolean('fresh');

        return response()->json([
            'fx' => $currencyService->getLiveRates($fresh),
            'weather' => $weatherService->getMultipleHubs([
                'Jakarta' => ['lat' => -6.1970, 'lng' => 106.8480, 'key' => 'jakarta_top'],
                'Singapore' => ['lat' => 1.3644, 'lng' => 103.9915, 'key' => 'singapore_hub'],
                'Frankfurt' => ['lat' => 50.0379, 'lng' => 8.5622, 'key' => 'frankfurt_hub'],
                'Tokyo' => ['lat' => 35.6762, 'lng' => 139.6503, 'key' => 'tokyo_hub'],
            ], $fresh),
            'server_time' => now()->timezone('Asia/Jakarta')->toIso8601String(),
        ]);
    }

    /**
     * Real-time global medical news endpoint.
     */
    public function news(Request $request, \App\Services\MedicalNewsService $newsService)
    {
        return response()->json([
            'updated_at' => now()->timezone('Asia/Jakarta')->format('H:i:s'),
            'items' => $newsService->getGlobalMedicalNews($request->boolean('fresh')),
        ]);
    }
}
