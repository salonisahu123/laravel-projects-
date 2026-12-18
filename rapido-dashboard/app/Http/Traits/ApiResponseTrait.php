<?php

namespace App\Http\Traits;

use Illuminate\Http\JsonResponse;

trait ApiResponseTrait
{
    /**
     * Standard Etiop User Mobile API Success Envelope (HTTP 200/201).
     */
    protected function successResponse(
        mixed $data = null,
        ?string $message = 'Operation completed successfully',
        int $statusCode = 200
    ): JsonResponse {
        $payload = [
            'success' => true,
            'statusCode' => $statusCode,
        ];

        if ($message !== null) {
            $payload['message'] = $message;
        }

        if ($data !== null) {
            $payload['data'] = $data;
        }

        $payload['metadata'] = [
            'serverEpochMs' => (int) round(microtime(true) * 1000),
        ];

        return response()->json($payload, $statusCode);
    }

    /**
     * Standard Etiop User Mobile API Error Envelope (HTTP 400, 401, 403, 404, 422, 500).
     */
    protected function errorResponse(
        string $message,
        int $statusCode = 400,
        string $error = 'VALIDATION_FAILED',
        array $details = []
    ): JsonResponse {
        $payload = [
            'success' => false,
            'statusCode' => $statusCode,
            'error' => $error,
            'message' => $message,
        ];

        if (! empty($details)) {
            $payload['details'] = $details;
        }

        return response()->json($payload, $statusCode);
    }
}

