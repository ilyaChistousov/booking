<?php

declare(strict_types=1);

namespace Feature;

use App\Models\Guide;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class GuideControllerTest extends TestCase
{
    use RefreshDatabase;


    /**
     * @dataProvider indexProvider
     */
    public function testIndex(?int $experienceYears, int $expectedCount): void
    {
        Guide::factory()->create(['experience_years' => 3, 'is_active' => true]);
        Guide::factory()->create(['experience_years' => 10, 'is_active' => true]);
        Guide::factory()->create(['experience_years' => 15, 'is_active' => true]);
        Guide::factory()->create(['experience_years' => 15, 'is_active' => false]);

        $response = $this->getJson(
            route('guide.index', ['min_experience' => $experienceYears])
        );

        $response->assertOk()
            ->assertJsonStructure(['success', 'data'])
            ->assertJson(['success' => true]);

        $this->assertCount($expectedCount, $response->json('data'));
    }

    public static function indexProvider(): array
    {
        return [
            'no_filter' => [
                'experienceYears' => null,
                'expectedCount' => 3,
            ],
            'with_10_years' => [
                'experienceYears' => 10,
                'expectedCount' => 2,
            ],
            'with_20_years' => [
                'experienceYears' => 20,
                'expectedCount' => 0,
            ],
        ];
    }
}
