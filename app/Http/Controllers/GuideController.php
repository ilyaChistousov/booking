<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\GuideIndexRequest;
use App\Http\Resources\GuideIndexResource;
use App\Http\Service\GuideService;
use Illuminate\Http\JsonResponse;

final class GuideController extends Controller
{
    public function __construct(public readonly GuideService $guideService)
    {
    }

    public function index(GuideIndexRequest $request): JsonResponse
    {
        $filters = $request->validated();

        $guides = $this->guideService->index($filters);

        return response()->json([
                'success' => true,
                'data' => GuideIndexResource::collection($guides),
            ]
        );
    }
}
