<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use App\Services\LegacyPmsApi;
use Exception;
use Illuminate\Http\JsonResponse;

class CheckInController extends Controller
{
    public function checkIn(string $reservationId): JsonResponse
    {
        $hotel = Hotel::current();
        $reservation = $hotel->reservations()->findOrFail($reservationId);

        $legacyApi = new LegacyPmsApi;

        try {
            $result = $legacyApi->checkInGuest($reservation->pms_reservation_id);
        } catch (Exception $e) {
            // Return validation error
            return response()->json(['error' => $e->getMessage()], 422);
        }

        $reservation->update([
            'status' => 'CHECKEDIN',
        ]);

        return response()->json($result);
    }
}
