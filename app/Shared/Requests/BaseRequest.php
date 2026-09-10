<?php

declare(strict_types=1);

namespace App\Shared\Requests;

use App\Shared\Services\ApiResponseService;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

/**
 * Base class for every FormRequest in every module.
 *
 * Its only job is to make sure a failed validation attempt against an API
 * endpoint returns the same JSON error shape every other error response
 * uses (via `ApiResponseService`), instead of Laravel's default
 * redirect-back-with-errors behavior (which is meant for traditional
 * Blade forms). Concrete requests only ever define `rules()` (and
 * optionally `authorize()`).
 */
abstract class BaseRequest extends FormRequest
{
    /**
     * By default, any authenticated user may make this request. Requests
     * that need real authorization should override this and/or rely on
     * a Policy via `$this->authorize()` inside `rules()`'s call site.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Return a consistent JSON error response when validation fails on
     * an API/JSON request, instead of Laravel's default redirect.
     */
    protected function failedValidation(Validator $validator): void
    {
        if (! $this->expectsJson() && ! $this->is('api/*')) {
            parent::failedValidation($validator);

            return;
        }

        throw new HttpResponseException(
            ApiResponseService::validationError($validator->errors()->toArray()),
        );
    }
}
