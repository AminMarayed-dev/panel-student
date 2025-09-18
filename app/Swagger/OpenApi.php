<?php

namespace App\Swagger;

use OpenApi\Annotations as OA;

/**
 * @OA\Info(
 *   title="Panel Student API",
 *   version="1.0.0",
 *   description="API for student panel (students, attendances, exams)"
 * )
 * @OA\Server(
 *   url="/",
 *   description="Local server (php artisan serve)"
 * )
 */
class OpenApi {}
