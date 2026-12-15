<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class HealthController extends Controller
{
    public function __invoke(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'CampusConnect API is running.',
            'version' => '1.0.0',
            'timestamp' => now()->toDateTimeString(),
        ]);
    }
}
