<?php

namespace App\Modules\Shared\Base;

abstract class BaseController
{
    public function checkIfUserCan(BaseFormRequest $request, $ability, $data = null)
    {
        if ($request->user()->cannot($ability, $data)) {
            abort(403);
        }
    }
}
