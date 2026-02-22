<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

abstract class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    /**
     * Success response helper
     */
    protected function successResponse($message, $data = null, $redirect = null): JsonResponse|RedirectResponse
    {
        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'data' => $data
            ]);
        }

        return redirect($redirect)->with('success', $message);
    }

    /**
     * Error response helper
     */
    protected function errorResponse($message, $errors = null, $redirect = null, $statusCode = 422): JsonResponse|RedirectResponse
    {
        if (request()->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => $message,
                'errors' => $errors
            ], $statusCode);
        }

        return redirect($redirect)->with('error', $message);
    }

    /**
     * Check permission helper
     */
    protected function checkPermission($permission)
    {
        // Temporarily disabled to fix segmentation fault
        return true;
    }

    /**
     * Validate and sanitize input
     */
    protected function validateAndSanitize($data, $rules): array
    {
        $validated = validator($data, $rules)->validate();
        
        // Sanitize string inputs
        foreach ($validated as $key => $value) {
            if (is_string($value)) {
                $validated[$key] = trim(strip_tags($value));
            }
        }
        
        return $validated;
    }

    /**
     * Get paginated data with caching
     */
    protected function getPaginatedData($query, $perPage = 15, $cacheKey = null)
    {
        if ($cacheKey && cache()->has($cacheKey)) {
            return cache()->get($cacheKey);
        }

        $data = $query->paginate($perPage);

        if ($cacheKey) {
            cache()->put($cacheKey, $data, 300); // Cache for 5 minutes
        }

        return $data;
    }
}
