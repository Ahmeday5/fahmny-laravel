<?php

namespace App\Shared\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller;

/**
 * Base controller for standard (web/Blade-style) controllers.
 *
 * Every module's web controllers extend this rather than Laravel's
 * Controller directly, so project-wide controller traits (authorization,
 * request validation helpers) are wired in exactly once. It carries no
 * business logic and no HTTP endpoints of its own.
 */
abstract class BaseController extends Controller
{
    use AuthorizesRequests, ValidatesRequests;
}
