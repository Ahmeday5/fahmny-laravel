<?php

declare(strict_types=1);

namespace App\Core\Enums;

/**
 * A generic ascending/descending direction, for any module that accepts a
 * sort direction on a listing endpoint. Not tied to any one column or
 * model — a module's own enum (e.g. `OrderSortColumn`) says *what* to sort
 * by; this says *which way*.
 */
enum SortDirection: string
{
    case Ascending = 'asc';
    case Descending = 'desc';
}
