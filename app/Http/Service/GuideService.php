<?php

declare(strict_types=1);

namespace App\Http\Service;

use App\Models\Guide;
use Illuminate\Database\Eloquent\Collection;

final readonly class GuideService
{
    public function index(array $filters): Collection
    {
        $query = Guide::query()
            ->where('is_active', true);

        if (isset($filters['min_experience'])) {
            $query->where('experience_years', '>=', $filters['min_experience']);
        }

        return $query->get();
    }
}
