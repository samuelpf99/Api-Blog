<?php

namespace App\Modules\User\Dto;

use App\Modules\Shared\Base\BaseDto;

class UserGetDto extends BaseDto
{

    public $id;

    public function __construct($data)
    {
        
        $this->id = $data['id'];
    }
}
