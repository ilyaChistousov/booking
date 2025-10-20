<?php

declare(strict_types=1);

namespace App\Http\Service;

use App\Exceptions\CreatingHuntingBookingValidationException;
use App\Models\Guide;
use App\Models\HuntingBooking;

final readonly class HuntingBookingService
{
    /**
     * @throws CreatingHuntingBookingValidationException
     */
    public function create(array $huntingFields): HuntingBooking
    {
        /** @var Guide $guide */
        $guide = Guide::query()->where([
            'id' => $huntingFields['guide_id'],
            'is_active' => true,
        ])->first();

        if (! $guide) {
            throw new CreatingHuntingBookingValidationException('Данный гид не активен', 422);
        }

        $guideBusy = HuntingBooking::guideBusy((int) $huntingFields['guide_id'], $huntingFields['date']);

        if ($guideBusy) {
            throw new CreatingHuntingBookingValidationException('На данную дату гид уже занят', 422);
        }

        return HuntingBooking::query()->create($huntingFields);
    }
}
