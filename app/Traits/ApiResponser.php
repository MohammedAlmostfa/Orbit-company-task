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
    /**
     * Return a standardized successful JSON response.
     *
     * @param string $message The success message.
     * @param array $extra Additional data to merge directly into the root level of the payload.
     * @param int $code The HTTP status code (defaults to 200).
     * @return JsonResponse
     */
    protected function success(string $message, array $extra = [], int $code = 200): JsonResponse
    {
        return response()->json(array_merge(['message' => $message], $extra), $code);
    }

    /**
     * Return a standardized error JSON response.
     *
     * @param string $message The error message description.
     * @param int $code The HTTP status code (defaults to 400).
     * @param mixed|null $errors Detailed validation or system errors payload.
     * @return JsonResponse
     */
    protected function error(string $message, int $code = 400, $errors = null): JsonResponse
    {
        $payload = ['message' => $message];

        if ($errors) {
            $payload['errors'] = $errors;
        }

        return response()->json($payload, $code);
    }
}
