<?php

namespace App\Modules\Shared\Base;

abstract class BaseController
{
    public function checkIfUserCan(BaseFormRequest $request, string $ability, mixed $data = null)
    {
        if ($request->user()->cannot($ability, $data)) {
            abort(403);
        }
    }
}
