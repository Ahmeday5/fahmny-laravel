<?php

declare(strict_types=1);

namespace App\Shared\Controllers;

use App\Shared\Traits\ApiResponse;

/**
 * Base controller for every API controller in the project.
 *
 * All response-building logic lives in `ApiResponseService`; the
 * `ApiResponse` trait forwards to it so `success()`/`error()`/etc. are
 * available on every API controller via `$this`, without each one having
 * to `use ApiResponse` individually.
 */
abstract class BaseApiController extends BaseController
{
    use ApiResponse;
}
