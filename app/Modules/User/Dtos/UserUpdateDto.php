<?php

namespace App\Modules\User\Dtos;

use App\Modules\Shared\Base\BaseDto;

class UserUpdateDto extends BaseDto
{
    public function __construct(
        public readonly int $id,
        public readonly ?string $name,
        public readonly ?string $email,
        public readonly ?string $password,
        public readonly ?string $state
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'],
            name: $data['name'] ?? null,
            email: $data['email'] ?? null,
            password: $data['password'] ?? null,
            state: $data['state'] ?? null,
        );
    }

    public function toArray(): array
    {
        $data = [
            'name'     => $this->name,
            'email'    => $this->email,
            'password' => $this->password ? bcrypt($this->password) : null,
            'state'    => $this->state,
        ];

        return array_filter($data, fn ($v) => ! is_null($v));
    }
}
