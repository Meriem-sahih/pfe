<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use Illuminate\Http\JsonResponse;

class DestinationController extends Controller
{
    public function index(): JsonResponse
    {
        $destinations = Destination::where('is_active', true)
            ->withCount([
                'trips' => fn ($query) => $query
                    ->where('status', 'published'),
            ])
            ->orderBy('name')
            ->get();

        return response()->json($destinations);
    }

    public function show(string $slug): JsonResponse
    {
        $destination = Destination::where('slug', $slug)
            ->where('is_active', true)
            ->with([
                'trips' => fn ($query) => $query
                    ->where('status', 'published')
                    ->orderBy('departure_date')
                    ->with('images'),
            ])
            ->firstOrFail();

        return response()->json($destination);
    }
}
