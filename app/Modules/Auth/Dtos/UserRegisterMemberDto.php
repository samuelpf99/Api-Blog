<?php

namespace App\Modules\Auth\Dtos;

use App\Modules\Shared\Base\BaseDto;

class UserRegisterMemberDto extends BaseDto
{
    public function __construct(public readonly string $name, public readonly string $email, public readonly string $password, public readonly string $state, public readonly string $role) {}

    public static function fromArray(array $data): self
    {
        return new self(name: $data['name'], email: $data['email'], password: $data['password'], state: $data['state'], role: $data['role']);
    }

    public function toArray(): array
    {
        return ['name' => $this->name, 'email' => $this->email, 'password' => $this->password, 'state' => $this->state, 'role' => $this->role];
    }
}
