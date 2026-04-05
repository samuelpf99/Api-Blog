<?php

namespace App\Modules\Shared\Helpers;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;

class HttpResponseHelper
{
    public static function success(string $message, Model|array|Collection|null $data = null, int $status = 200): JsonResponse
    {

        return response()->json(['success' => true, 'message' => $message, 'data' => $data], $status);
    }

    public static function error(string $message, array $errors = [], int $status = 400): JsonResponse
    {

        return response()->json(['success' => false, 'message' => $message, 'errors' => $errors], $status);
    }
}
