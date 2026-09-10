<?php

declare(strict_types=1);

namespace App\Core\ValueObjects;

/**
 * Base class for every Value Object in every module.
 *
 * A Value Object (e.g. a future `Money`, `EmailAddress`) is defined by its
 * value, not an identity — two instances with the same data are
 * considered equal, and once constructed they never change. Concrete
 * value objects declare their own `public readonly` properties and a
 * constructor that validates them; this base class only supplies the
 * one behavior every value object needs — comparing itself to another
 * instance of the same type by value.
 *
 * This class holds no business logic and no fields of its own.
 */
abstract class BaseValueObject
{
    /**
     * Whether this value object is equal in value to another instance
     * of the same concrete class.
     */
    public function equals(self $other): bool
    {
        return $other::class === static::class
            && $other->toArray() === $this->toArray();
    }

    /**
     * Convert the value object to a plain array, keyed by public
     * property name.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return get_object_vars($this);
    }
}
