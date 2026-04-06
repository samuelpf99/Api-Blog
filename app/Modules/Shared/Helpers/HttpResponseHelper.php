<?php

namespace App\Modules\Shared\Helpers;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;

class HttpResponseHelper
{
    public static function success(string|null $message = null, Model|array|Collection|null $data = null, int $status = 200): JsonResponse
    {

        return response()->json(['success' => true, 'message' => $message, 'data' => $data], $status);
    }

    public static function error(string|null $message = null, array $errors = [], int $status = 500): JsonResponse
    {

        return response()->json(['success' => false, 'message' => $message, 'errors' => $errors], $status);
    }
}
