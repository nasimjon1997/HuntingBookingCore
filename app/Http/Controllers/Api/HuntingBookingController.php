<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreHuntingBookingRequest;
use App\Models\Guide;
use App\Models\HuntingBooking;
use Illuminate\Http\JsonResponse;

class HuntingBookingController extends Controller
{
    public function store(StoreHuntingBookingRequest $request): JsonResponse
    {
        $guide = Guide::find($request->guide_id);

        if (!$guide->is_active) {
            return response()->json([
                'message' => 'Selected guide is not active.',
            ], 422);
        }

        if (!$guide->isAvailableOnDate($request->date)) {
            return response()->json([
                'message' => 'Selected guide is not available on this date.',
            ], 422);
        }

        $booking = HuntingBooking::create($request->validated());

        return response()->json([
            'message' => 'Booking created successfully.',
            'booking' => $booking,
        ], 201);
    }
}