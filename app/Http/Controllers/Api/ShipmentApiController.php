<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ShipmentApiController extends Controller
{
    // Placeholder methods for demo; return simple JSON responses.
    public function index(Request $request)
    {
        return response()->json(['message' => 'Shipment list placeholder']);
    }

    public function store(Request $request)
    {
        return response()->json(['message' => 'Shipment created placeholder']);
    }

    public function show($id)
    {
        return response()->json(['message' => "Shipment {$id} details placeholder"]);
    }

    public function update(Request $request, $id)
    {
        return response()->json(['message' => "Shipment {$id} updated placeholder"]);
    }

    public function destroy($id)
    {
        return response()->json(['message' => "Shipment {$id} deleted placeholder"]);
    }

    // Tracking endpoints
    public function getTracking($id)
    {
        return response()->json(['message' => "Get tracking for shipment {$id} placeholder"]);
    }

    public function postTracking(Request $request, $id)
    {
        return response()->json(['message' => "Post tracking for shipment {$id} placeholder"]);
    }

    // Exception endpoints
    public function getExceptions($id)
    {
        return response()->json(['message' => "Get exceptions for shipment {$id} placeholder"]);
    }

    public function postException(Request $request, $id)
    {
        return response()->json(['message' => "Post exception for shipment {$id} placeholder"]);
    }

    public function patchException(Request $request, $id)
    {
        return response()->json(['message' => "Patch exception {$id} placeholder"]);
    }

    // Carriers & Locations
    public function listCarriers()
    {
        return response()->json(['message' => 'List carriers placeholder']);
    }

    public function storeCarrier(Request $request)
    {
        return response()->json(['message' => 'Store carrier placeholder']);
    }

    public function listLocations()
    {
        return response()->json(['message' => 'List locations placeholder']);
    }

    public function storeLocation(Request $request)
    {
        return response()->json(['message' => 'Store location placeholder']);
    }
}
