<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Trip;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $bookings = Booking::where('user_id', $request->user()->id)
            ->with(['trip.destination', 'travelers'])
            ->orderByDesc('created_at')
            ->get();

        return response()->json($bookings);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'trip_id' => ['required', 'integer', 'exists:trips,id'],
            'contact_phone' => ['required', 'string', 'max:30'],
            'travelers' => ['required', 'array', 'min:1', 'max:20'],
            'travelers.*.first_name' => ['required', 'string', 'max:100'],
            'travelers.*.last_name' => ['required', 'string', 'max:100'],
            'travelers.*.date_of_birth' => ['required', 'date', 'before:today'],
            'travelers.*.nationality' => ['required', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $numberOfPeople = count($data['travelers']);

        $booking = DB::transaction(function () use (
            $request,
            $data,
            $numberOfPeople
        ) {
            $trip = Trip::whereKey($data['trip_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $trip->status !== 'published' ||
                !$trip->destination()->where('is_active', true)->exists()
            ) {
                throw ValidationException::withMessages([
                    'trip_id' => ['Cette excursion n’est pas disponible.'],
                ]);
            }

            if ($trip->departure_date->toDateString() < now()->toDateString()) {
                throw ValidationException::withMessages([
                    'trip_id' => ['La date de départ est déjà passée.'],
                ]);
            }

            $reservedSeats = Booking::where('trip_id', $trip->id)
                ->whereIn('status', ['pending', 'confirmed'])
                ->sum('number_of_people');

            if ($reservedSeats + $numberOfPeople > $trip->capacity) {
                throw ValidationException::withMessages([
                    'travelers' => [
                        'Le nombre de places disponibles est insuffisant.',
                    ],
                ]);
            }

            $booking = Booking::create([
                'user_id' => $request->user()->id,
                'trip_id' => $trip->id,
                'contact_name' => $request->user()->name,
                'contact_email' => $request->user()->email,
                'contact_phone' => $data['contact_phone'],
                'number_of_people' => $numberOfPeople,
                'total_price' => round(
                    (float) $trip->price_per_person * $numberOfPeople,
                    2
                ),
                'notes' => $data['notes'] ?? null,
            ]);

            $booking->travelers()->createMany($data['travelers']);

            return $booking;
        });

        $booking->load(['trip.destination', 'travelers']);

        return response()->json([
            'message' => 'Votre demande de réservation a été envoyée.',
            'booking' => $booking,
        ], 201);
    }

    public function cancel(Request $request, Booking $booking): JsonResponse
    {
        if ($booking->user_id !== $request->user()->id) {
            abort(403, 'Vous ne pouvez pas modifier cette réservation.');
        }

        if ($booking->status !== 'pending') {
            throw ValidationException::withMessages([
                'booking' => [
                    'Seules les réservations en attente peuvent être annulées.',
                ],
            ]);
        }

        $booking->update(['status' => 'cancelled']);

        return response()->json([
            'message' => 'Votre réservation a été annulée.',
            'booking' => $booking,
        ]);
    }
}