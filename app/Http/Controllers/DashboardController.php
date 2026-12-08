<?php

namespace App\Http\Controllers;

use App\Models\Carrier;
use App\Models\Notification;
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

        // 5 Core KPI metrics (matching executive dashboard layout)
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

        // Delay rate breakdown by Carrier (for Donut Chart)
        $allScopedShipments = (clone $query)->with('carrier')->get();
        $carrierDelayStats = Carrier::all()->map(function (Carrier $carrier) use ($allScopedShipments) {
            $handled = $allScopedShipments->where('carrier_id', $carrier->id);
            $total = $handled->count();
            $delayed = $handled->where('is_delayed', true)->count();
            $rate = $total > 0 ? round(($delayed / $total) * 100, 1) : 0.0;

            return [
                'name' => $carrier->name,
                'code' => $carrier->code,
                'total' => $total,
                'delayed' => $delayed,
                'delay_rate' => $rate,
            ];
        })->values();

        $avgDelayRate = $totalShipments > 0 ? round(($delayedCount / $totalShipments) * 100, 1) : 0.0;

        // Recent Shipments table (Operator prioritizes active/delayed shipments at the top)
        $recentQuery = (clone $query)
            ->with(['customer', 'carrier', 'origin', 'destination', 'items', 'latestTrackingEvent', 'openExceptions']);

        if ($user->isOperator()) {
            $recentQuery->orderByRaw("CASE WHEN status NOT IN ('DELIVERED', 'CANCELLED') THEN 0 ELSE 1 END")
                ->orderByDesc('is_delayed');
        }

        $recentShipments = $recentQuery->latest()->take(8)->get();

        $activeShipments = $recentShipments->take(6);

        // Recent tracking events
        $recentEventsQuery = TrackingEvent::with(['shipment', 'location', 'recordedBy'])
            ->latest('event_time')
            ->take(6);

        if ($user->isCustomer()) {
            $recentEventsQuery->whereHas('shipment', function ($q) use ($user) {
                $q->where('customer_id', $user->id);
            });
        }
        $recentEvents = $recentEventsQuery->get();

        // Role-specific operational panels
        $customerNotifications = $user->isCustomer()
            ? Notification::with('shipment')->where('user_id', $user->id)->latest()->take(5)->get()
            : collect();

        $operatorQueue = $user->isOperator()
            ? Shipment::with(['origin', 'destination', 'carrier', 'items', 'openExceptions'])
                ->whereIn('status', ['REGISTERED', 'CRYOPACKED', 'PICKED_UP', 'IN_TRANSIT', 'CUSTOMS_HOLD', 'OUT_FOR_DELIVERY'])
                ->orderByDesc('is_delayed')
                ->latest()
                ->take(8)
                ->get()
            : collect();

        $weatherHubs = $this->weatherService->getMultipleHubs([
            'Jakarta' => ['lat' => -6.1970, 'lng' => 106.8480, 'key' => 'jakarta_hub'],
            'Singapore' => ['lat' => 1.3644, 'lng' => 103.9915, 'key' => 'singapore_hub'],
            'Frankfurt' => ['lat' => 50.0379, 'lng' => 8.5622, 'key' => 'frankfurt_hub'],
            'Tokyo' => ['lat' => 35.6762, 'lng' => 139.6503, 'key' => 'tokyo_hub'],
        ]);

        $fxData = $this->currencyService->getLiveRates();
        $globalNews = $this->newsService->getGlobalMedicalNews();

        return view('dashboard.index', compact(
            'user',
            'totalShipments',
            'inTransitCount',
            'deliveredCount',
            'delayedCount',
            'openExceptionsCount',
            'statusBreakdown',
            'tempBreakdown',
            'carrierDelayStats',
            'avgDelayRate',
            'recentShipments',
            'activeShipments',
            'recentEvents',
            'customerNotifications',
            'operatorQueue',
            'weatherHubs',
            'fxData',
            'globalNews'
        ));
    }
}
