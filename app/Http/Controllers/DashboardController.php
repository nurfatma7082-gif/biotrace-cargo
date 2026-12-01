<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\TrackingEvent;
use App\Services\CurrencyService;
use App\Services\MedicalNewsService;
use App\Services\WeatherService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(
        protected WeatherService $weatherService,
        protected CurrencyService $currencyService,
        protected MedicalNewsService $newsService
    ) {}

    public function index(Request $request)
    {
        $user = $request->user();

        $query = Shipment::query();
        if ($user->isCustomer()) {
            $query->where('customer_id', $user->id);
        }

        $totalShipments = (clone $query)->count();
        $inTransitCount = (clone $query)->whereIn('status', ['IN_TRANSIT', 'PICKED_UP', 'OUT_FOR_DELIVERY', 'CUSTOMS_HOLD'])->count();
        $deliveredCount = (clone $query)->where('status', 'DELIVERED')->count();
        $delayedCount = (clone $query)->where('is_delayed', true)->count();

        $exceptionsQuery = ShipmentException::query();
        if ($user->isCustomer()) {
            $exceptionsQuery->whereHas('shipment', function ($q) use ($user) {
                $q->where('customer_id', $user->id);
            });
        }
        $openExceptionsCount = $exceptionsQuery->whereIn('status', ['OPEN', 'INVESTIGATING'])->count();

        $statusBreakdown = (clone $query)
            ->selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        $tempBreakdown = (clone $query)
            ->selectRaw('storage_temp, count(*) as count')
            ->groupBy('storage_temp')
            ->pluck('count', 'storage_temp')
            ->toArray();

        $recentEventsQuery = TrackingEvent::with(['shipment', 'location', 'recordedBy'])
            ->latest('event_time')
            ->take(6);

        if ($user->isCustomer()) {
            $recentEventsQuery->whereHas('shipment', function ($q) use ($user) {
                $q->where('customer_id', $user->id);
            });
        }
        $recentEvents = $recentEventsQuery->get();

        $activeShipments = (clone $query)
            ->with(['origin', 'destination', 'carrier', 'items', 'latestTrackingEvent', 'openExceptions'])
            ->latest()
            ->take(6)
            ->get();

        $weatherHubs = [
            'Jakarta' => $this->weatherService->getWeatherAt(-6.1970, 106.8480, 'jakarta_hub'),
            'Singapore' => $this->weatherService->getWeatherAt(1.3644, 103.9915, 'singapore_hub'),
            'Frankfurt' => $this->weatherService->getWeatherAt(50.0379, 8.5622, 'frankfurt_hub'),
            'Tokyo' => $this->weatherService->getWeatherAt(35.6762, 139.6503, 'tokyo_hub'),
        ];

        $fxData = $this->currencyService->getLiveRates();
        $globalNews = $this->newsService->getGlobalMedicalNews();

        return view('dashboard.index', compact(
            'totalShipments',
            'inTransitCount',
            'deliveredCount',
            'delayedCount',
            'openExceptionsCount',
            'statusBreakdown',
            'tempBreakdown',
            'recentEvents',
            'activeShipments',
            'weatherHubs',
            'fxData',
            'globalNews'
        ));
    }
}
