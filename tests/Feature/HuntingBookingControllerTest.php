<?php

declare(strict_types=1);

namespace Feature;

use App\Models\Guide;
use App\Models\HuntingBooking;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class HuntingBookingControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @dataProvider createProvider
     */
    public function testCreate(array $bookingData, array $guideData, int $expectedStatus): void
    {
        $guide = Guide::factory()->create(['is_active' => $guideData['is_active']]);

        if ($guideData['is_busy']) {
            HuntingBooking::factory()->create([
                'guide_id' => $guide->id,
                ...$bookingData,
            ]);
        }

        $bookingData['guide_id'] = $guide->id;

        $response = $this->postJson(
            route('booking.create'),
            $bookingData
        );

        $response->assertStatus($expectedStatus);

        if ($expectedStatus === 201 || $guideData['is_busy']) {
            $this->assertDatabaseCount('hunting_bookings', 1);
        } else {
            $this->assertDatabaseCount('hunting_bookings', 0);
        }
    }

    public static function createProvider(): array
    {
        $bookingData = [
            'tour_name' => 'Tour',
            'hunter_name' => 'Hunter',
            'date' => '2025-10-20',
            'participants_count' => 3,
        ];

        $guideData = [
            'is_active' => true,
            'is_busy' => false,
        ];

        return [
            'success_booking' => [
                'bookingData' => $bookingData,
                'guideData' => $guideData,
                'expectedStatus' => 201,
            ],
            'guide_not_active' => [
                'bookingData' => $bookingData,
                'guideData' => array_merge($guideData, ['is_active' => false]),
                'expectedStatus' => 422,
            ],
            'guide_is_busy' => [
                'bookingData' => $bookingData,
                'guideData' => array_merge($guideData, ['is_busy' => true]),
                'expectedStatus' => 422,
            ],
        ];
    }
}
