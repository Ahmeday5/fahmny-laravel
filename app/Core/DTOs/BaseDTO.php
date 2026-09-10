<?php

declare(strict_types=1);

namespace App\Core\DTOs;

/**
 * Base class for every Data Transfer Object in every module.
 *
 * A DTO carries data between layers (e.g. from a validated Request into a
 * Service, or out of a Service to a Resource) as a typed, immutable value
 * instead of a loosely-shaped array. Concrete DTOs declare their fields as
 * `public readonly` properties in their own constructor; this base class
 * only supplies the one behavior every DTO needs — turning itself back
 * into an array.
 *
 * This class holds no business logic and no fields of its own.
 */
abstract class BaseDTO
{
    /**
     * Convert the DTO to a plain array, keyed by public property name.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return get_object_vars($this);
    }
}
