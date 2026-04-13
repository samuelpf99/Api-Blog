<?php

namespace App\Modules\Auth\Dtos;

use App\Modules\Shared\Base\BaseDto;

class UserLoginDto extends BaseDto
{
    public function __construct(public readonly string $email, public readonly string $password) {}

    public static function fromArray(array $data): self
    {
        return new self(email: $data['email'], password: $data['password']);
    }

    public function toArray(): array
    {
        return ['email' => $this->email, 'password' => $this->password];
    }
}
