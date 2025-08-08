<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BaseController extends Controller
{
    // Standard success response (200 OK)
    public function sendResponse($result, $message, $code = 200)
    {
        $response = [
            'success' => true,
            'data' => $result,
            'message' => $message,
        ];
        return response()->json($response, $code);
    }

    // Standard error response (400 Bad Request)
    public function sendError($error, $errorMessages = [], $code = 400)
    {
        $response = [
            'success' => false,
            'message' => $error,
        ];

        if (!empty($errorMessages)) {
            $response['errors'] = $errorMessages;
        }

        return response()->json($response, $code);
    }

    // 201 Created response
    public function sendCreated($result, $message = 'Resource created successfully')
    {
        return $this->sendResponse($result, $message, 201);
    }

    // 204 No Content response
    public function sendNoContent($message = 'No content available')
    {
        return response()->json([
            'success' => true,
            'message' => $message
        ], 204);
    }

    // 401 Unauthorized response
    public function sendUnauthorized($message = 'Unauthorized access')
    {
        return response()->json([
            'success' => false,
            'message' => $message
        ], 401);
    }

    // 403 Forbidden response
    public function sendForbidden($message = 'Forbidden access')
    {
        return response()->json([
            'success' => false,
            'message' => $message
        ], 403);
    }

    // 404 Not Found response
    public function sendNotFound($message = 'Resource not found', $errorMessages = [])
    {
        return $this->sendError($message, $errorMessages, 404);
    }

    // 422 Unprocessable Entity (Validation errors)
    public function sendValidationError($error, $errorMessages)
    {
        return $this->sendError($error, $errorMessages, 422);
    }

    // 500 Internal Server Error
    public function sendServerError($message = 'Internal server error', $errorMessages = [])
    {
        return $this->sendError($message, $errorMessages, 500);
    }

    // 503 Service Unavailable
    public function sendServiceUnavailable($message = 'Service temporarily unavailable')
    {
        return response()->json([
            'success' => false,
            'message' => $message
        ], 503);
    }
}
