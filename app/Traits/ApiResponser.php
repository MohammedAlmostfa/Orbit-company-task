<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;

/**
 * Trait ApiResponser
 *
 * Centralizes the shape of every JSON response so controllers don't
 * repeat response boilerplate. $extra lets a controller attach the
 * resource under whatever key the API spec requires (e.g. 'product',
 * 'category'), keeping the exact contract from the documentation.
 */
trait ApiResponser
{
    protected function success(string $message, array $extra = [], int $code = 200): JsonResponse
    {
        return response()->json(array_merge(['message' => $message], $extra), $code);
    }

    protected function error(string $message, int $code = 400, $errors = null): JsonResponse
    {
        $payload = ['message' => $message];

        if ($errors) {
            $payload['errors'] = $errors;
        }

        return response()->json($payload, $code);
    }
}
