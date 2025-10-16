<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\BaseResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BaseController extends Controller
{
    /**
     * Create a standardized success response
     *
     * @param mixed $data
     * @param string $message
     * @param int $statusCode
     * @return \Illuminate\Http\JsonResponse
     */
    protected function success($data = null, $message = 'Success', $statusCode = 200)
    {
        return BaseResource::success($data, $message, $statusCode);
    }

    /**
     * Create a standardized error response
     *
     * @param string $message
     * @param mixed $errors
     * @param int $statusCode
     * @return \Illuminate\Http\JsonResponse
     */
    protected function error($message = 'An error occurred', $errors = null, $statusCode = 400)
    {
        return BaseResource::error($message, $errors, $statusCode);
    }

    /**
     * Create a standardized validation error response
     *
     * @param mixed $errors
     * @param string $message
     * @return \Illuminate\Http\JsonResponse
     */
    protected function validationError($errors, $message = 'Validation failed')
    {
        return BaseResource::validationError($errors, $message);
    }

    /**
     * Create a standardized not found response
     *
     * @param string $message
     * @return \Illuminate\Http\JsonResponse
     */
    protected function notFound($message = 'Resource not found')
    {
        return BaseResource::notFound($message);
    }

    /**
     * Create a standardized unauthorized response
     *
     * @param string $message
     * @return \Illuminate\Http\JsonResponse
     */
    protected function unauthorized($message = 'Unauthorized')
    {
        return BaseResource::unauthorized($message);
    }

    /**
     * Create a standardized forbidden response
     *
     * @param string $message
     * @return \Illuminate\Http\JsonResponse
     */
    protected function forbidden($message = 'Forbidden')
    {
        return BaseResource::forbidden($message);
    }

    /**
     * Create a standardized created response
     *
     * @param mixed $data
     * @param string $message
     * @return \Illuminate\Http\JsonResponse
     */
    protected function created($data = null, $message = 'Resource created successfully')
    {
        return BaseResource::created($data, $message);
    }

    /**
     * Create a standardized updated response
     *
     * @param mixed $data
     * @param string $message
     * @return \Illuminate\Http\JsonResponse
     */
    protected function updated($data = null, $message = 'Resource updated successfully')
    {
        return BaseResource::updated($data, $message);
    }

    /**
     * Create a standardized deleted response
     *
     * @param string $message
     * @return \Illuminate\Http\JsonResponse
     */
    protected function deleted($message = 'Resource deleted successfully')
    {
        return BaseResource::deleted($message);
    }

    /**
     * Create a standardized paginated response
     *
     * @param mixed $data
     * @param string $message
     * @return \Illuminate\Http\JsonResponse
     */
    protected function paginated($data, $message = 'Data retrieved successfully')
    {
        return BaseResource::paginated($data, $message);
    }

    /**
     * Create a standardized collection response
     *
     * @param mixed $data
     * @param string $message
     * @return \Illuminate\Http\JsonResponse
     */
    protected function collection($data, $message = 'Data retrieved successfully')
    {
        return BaseResource::collection($data, $message);
    }

    /**
     * Validate request data with custom rules
     *
     * @param Request $request
     * @param array $rules
     * @param array $messages
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validateRequest(Request $request, array $rules, array $messages = [])
    {
        return Validator::make($request->all(), $rules, $messages);
    }

    /**
     * Handle validation and return error response if validation fails
     *
     * @param Request $request
     * @param array $rules
     * @param array $messages
     * @return \Illuminate\Http\JsonResponse|null
     */
    protected function validateOrFail(Request $request, array $rules, array $messages = [])
    {
        $validator = $this->validateRequest($request, $rules, $messages);

        if ($validator->fails()) {
            return $this->validationError($validator->errors());
        }

        return null;
    }

    /**
     * Get the authenticated user
     *
     * @return \App\Models\User
     */
    protected function getAuthUser()
    {
        return auth('api')->user();
    }

    /**
     * Check if user has specific role
     *
     * @param string $role
     * @return bool
     */
    protected function hasRole($role)
    {
        $user = $this->getAuthUser();
        return $user && $user->hasRole($role);
    }

    /**
     * Check if user is admin
     *
     * @return bool
     */
    protected function isAdmin()
    {
        return $this->hasRole('admin');
    }

    /**
     * Handle exceptions and return standardized error response
     *
     * @param \Exception $e
     * @param string $message
     * @return \Illuminate\Http\JsonResponse
     */
    protected function handleException(\Exception $e, $message = 'An error occurred')
    {
        \Log::error('API Error: ' . $e->getMessage(), [
            'file' => $e->getFile(),
            'line' => $e->getLine(),
            'trace' => $e->getTraceAsString()
        ]);

        // In development, return detailed error
        if (config('app.debug')) {
            return $this->error($message, [
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ], 500);
        }

        // In production, return generic error
        return $this->error($message, null, 500);
    }
}