<?php

namespace App\Http\Controllers;

use App\Models\Trip;
use Illuminate\Http\JsonResponse;

class TripController extends Controller
{
    public function index(): JsonResponse
    {
        $trips = Trip::where('status', 'published')
            ->whereHas('destination', function ($query) {
                $query->where('is_active', true);
            })
            ->with([
                'destination:id,name,slug',
                'images',
            ])
            ->orderBy('departure_date')
            ->get();

        return response()->json($trips);
    }

    public function show(int $id): JsonResponse
    {
        $trip = Trip::where('status', 'published')
            ->whereHas('destination', function ($query) {
                $query->where('is_active', true);
            })
            ->with([
                'destination:id,name,slug',
                'images',
            ])
            ->findOrFail($id);

        return response()->json($trip);
    }
}
