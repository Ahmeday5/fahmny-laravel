<?php

namespace App\Shared\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Base class for every API Resource in every module.
 *
 * Eloquent API Resources already are the correct, native Laravel mechanism
 * for shaping model output — this class does not reimplement that. It
 * exists purely so that any project-wide additions to every resource's
 * output (e.g. a `meta` block, consistent date formatting) are made once,
 * here, rather than in every concrete resource's `toArray()`.
 */
abstract class BaseResource extends JsonResource
{
    //
}
