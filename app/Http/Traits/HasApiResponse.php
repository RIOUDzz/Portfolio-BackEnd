<?php

namespace App\Http\Traits;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\ModelNotFoundException;

/**
 * Trait for handling API responses consistently
 */
trait HasApiResponse
{
    /**
     * Success response
     */
    protected function successResponse(
        mixed $data = null, 
        string $message = 'Success', 
        int $statusCode = 200
    ): JsonResponse {
        $response = [
            'status' => 'success',
            'message' => $message,
        ];

        if ($data !== null) {
            $response['data'] = $data;
        }

        return response()->json($response, $statusCode);
    }

    /**
     * Error response
     */
    protected function errorResponse(
        string $message = 'An error occurred', 
        int $statusCode = 500,
        ?string $errorCode = null
    ): JsonResponse {
        $response = [
            'status' => 'error',
            'message' => $message,
        ];

        if ($errorCode !== null) {
            $response['code'] = $errorCode;
        }

        return response()->json($response, $statusCode);
    }

    /**
     * Handle exceptions consistently
     */
    protected function handleException(
        \Throwable $e, 
        string $action, 
        ?int $id = null,
        ?array $context = null
    ): JsonResponse {
        $context = array_merge($context ?? [], [
            'exception' => get_class($e),
            'message' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
        ]);

        if ($id !== null) {
            $context['resource_id'] = $id;
        }

        if ($e instanceof ModelNotFoundException) {
            Log::warning("Failed to find resource: {$e->getMessage()}", $context);
            return $this->errorResponse('Resource not found', 404, 'not_found');
        }

        Log::error("Failed to {$action}", $context);
        
        return $this->errorResponse(
            'An error occurred while processing your request',
            500,
            'server_error'
        );
    }
}
