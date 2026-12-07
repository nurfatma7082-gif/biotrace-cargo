<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Carrier;
use App\Models\Shipment;
use App\Models\ShipmentException;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    /**
     * Display the executive management report with filters, SLA KPIs, and charts.
     */
    public function index(Request $request)
    {
        if (! $request->user()->isAdmin()) {
            abort(403, 'Akses ditolak: Laporan Manajemen hanya dapat diakses oleh Admin.');
        }

        $shipmentsQuery = $this->buildFilteredQuery($request);
        $shipments = (clone $shipmentsQuery)
            ->with(['customer', 'carrier', 'origin', 'destination', 'items', 'openExceptions', 'latestTrackingEvent'])
            ->latest()
            ->get();

        $totalShipments = $shipments->count();
        $deliveredCount = $shipments->where('status', 'DELIVERED')->count();
        $delayedCount = $shipments->where('is_delayed', true)->count();
        $activeCount = $shipments->whereIn('status', ['REGISTERED', 'CRYOPACKED', 'PICKED_UP', 'IN_TRANSIT', 'CUSTOMS_HOLD', 'OUT_FOR_DELIVERY'])->count();
        $onTimeCount = max(0, $totalShipments - $delayedCount);
        $slaOnTimePct = $totalShipments > 0 ? round(($onTimeCount / $totalShipments) * 100, 1) : 100.0;

        $shipmentIds = $shipments->pluck('id');
        $exceptions = ShipmentException::with('shipment')
            ->when($shipmentIds->isNotEmpty(), fn ($q) => $q->whereIn('shipment_id', $shipmentIds))
            ->when($shipmentIds->isEmpty(), fn ($q) => $q->whereRaw('1 = 0'))
            ->latest('detected_at')
            ->get();

        $openExceptionsCount = $exceptions->whereIn('status', ['OPEN', 'INVESTIGATING'])->count();
        $resolvedExceptionsCount = $exceptions->where('status', 'RESOLVED')->count();
        $tempExcursionCount = $exceptions->where('exception_type', 'TEMPERATURE_EXCURSION')->count();
        $coldChainCompliancePct = $totalShipments > 0
            ? round((max(0, $totalShipments - $tempExcursionCount) / $totalShipments) * 100, 1)
            : 100.0;

        $modeBreakdown = [
            'air' => $shipments->where('transport_mode', 'air')->count(),
            'land' => $shipments->where('transport_mode', 'land')->count(),
            'sea' => $shipments->where('transport_mode', 'sea')->count(),
        ];

        $tempBreakdown = [
            'CRYO_LN2' => $shipments->where('storage_temp', 'CRYO_LN2')->count(),
            'DRY_ICE' => $shipments->where('storage_temp', 'DRY_ICE')->count(),
            'CHILLED' => $shipments->where('storage_temp', 'CHILLED')->count(),
        ];

        $carrierStats = Carrier::all()->map(function (Carrier $carrier) use ($shipments) {
            $handled = $shipments->where('carrier_id', $carrier->id);
            $count = $handled->count();
            $delayed = $handled->where('is_delayed', true)->count();
            $onTimePct = $count > 0 ? round((($count - $delayed) / $count) * 100, 1) : 100.0;

            return [
                'name' => $carrier->name,
                'code' => $carrier->code,
                'certified' => (bool) $carrier->is_cold_chain_certified,
                'total' => $count,
                'delayed' => $delayed,
                'on_time_pct' => $onTimePct,
            ];
        });

        $auditLogs = AuditLog::with('user')->latest()->take(8)->get();

        return view('reports.index', compact(
            'shipments',
            'totalShipments',
            'deliveredCount',
            'delayedCount',
            'activeCount',
            'slaOnTimePct',
            'exceptions',
            'openExceptionsCount',
            'resolvedExceptionsCount',
            'coldChainCompliancePct',
            'modeBreakdown',
            'tempBreakdown',
            'carrierStats',
            'auditLogs'
        ));
    }

    /**
     * Export filtered management report as UTF-8 CSV for Excel.
     */
    public function export(Request $request): StreamedResponse
    {
        if (! $request->user()->isAdmin()) {
            abort(403, 'Akses ditolak: Ekspor Laporan Manajemen hanya untuk Admin.');
        }

        $shipments = $this->buildFilteredQuery($request)
            ->with(['customer', 'carrier', 'origin', 'destination', 'items', 'latestTrackingEvent'])
            ->latest()
            ->get();

        $filename = 'laporan-manajemen-biotrace-' . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($shipments) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM for clean Excel rendering
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'No. Pengiriman',
                'Spesimen',
                'Moda Transportasi',
                'Kelas Suhu',
                'Suhu Terakhir (C)',
                'Status',
                'Asal',
                'Tujuan',
                'Carrier',
                'Klien / RS',
                'Keterlambatan (Jam)',
                'ETA',
            ]);

            foreach ($shipments as $s) {
                $modeLabel = match ($s->transport_mode) {
                    'land' => 'Darat',
                    'sea' => 'Air / Laut',
                    default => 'Udara',
                };

                fputcsv($handle, [
                    $s->shipment_number,
                    $s->items->first()?->specimen_type ?? '-',
                    $modeLabel,
                    $s->storage_temp,
                    $s->latestTrackingEvent?->recorded_temp_celsius ?? '-',
                    $s->status,
                    $s->origin?->city ?? '-',
                    $s->destination?->city ?? '-',
                    $s->carrier?->name ?? '-',
                    $s->customer?->organization ?? $s->customer?->name ?? '-',
                    $s->is_delayed ? $s->delay_hours : 0,
                    $s->estimated_arrival?->format('Y-m-d H:i') ?? '-',
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    protected function buildFilteredQuery(Request $request)
    {
        $user = $request->user();
        $query = Shipment::query();

        if ($user->isCustomer()) {
            $query->where('customer_id', $user->id);
        }

        if ($request->filled('transport_mode')) {
            $query->where('transport_mode', $request->transport_mode);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('storage_temp')) {
            $query->where('storage_temp', $request->storage_temp);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        return $query;
    }
}
