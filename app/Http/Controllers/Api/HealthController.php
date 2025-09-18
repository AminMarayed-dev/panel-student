<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use OpenApi\Annotations as OA;

class HealthController extends Controller
{
    /**
     * @OA\Get(
     *   path="/api/health",
     *   operationId="healthCheck",
     *   tags={"Health"},
     *   summary="Health check",
     *   @OA\Response(response=200, description="OK")
     * )
     */
    public function __invoke()
    {
        return response()->json(['status' => 'ok']);
    }
}
