<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Exceptions\CreatingHuntingBookingValidationException;
use App\Http\Requests\HuntingBookingRequest;
use App\Http\Resources\HuntingBookingResource;
use App\Http\Service\HuntingBookingService;
use Illuminate\Http\JsonResponse;

final class HuntingBookingController extends Controller
{
    public function __construct(public readonly HuntingBookingService $huntingBookingService)
    {
    }

    /**
     * @throws CreatingHuntingBookingValidationException
     */
    public function create(HuntingBookingRequest $request): JsonResponse
    {
        $bookingFields = $request->validated();

        $booking = $this->huntingBookingService->create($bookingFields);

        return response()->json([
            'success' => true,
            'data' => HuntingBookingResource::make($booking),
        ], 201);
    }
}
