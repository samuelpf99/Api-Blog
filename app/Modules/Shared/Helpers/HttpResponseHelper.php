<?php

namespace App\Modules\Shared\Helpers;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;

class HttpResponseHelper
{
    public static function success(?string $message = null, Model|array|Collection|null $data = null, int $status = 200): JsonResponse
    {
        $response = ['message' => $message, 'data' => $data];
        if (is_null($data)) {
            unset($response['data']);
        }
        if (is_null($message)) {
            unset($response['message']);
        }
        return response()->json(['message' => $message, 'data' => $data], $status);
    }

    public static function error(?string $message = null, array $errors = [], int $status = 500): JsonResponse
    {
        $response = ['message' => $message, 'errors' => $errors];
        if (empty($errors)) {
            unset($response['errors']);
        }
        if (is_null($message)) {
            unset($response['message']);
        }
        return response()->json($response, $status);
    }
}
