<?php

namespace App\Modules\Shared\Helpers;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

final class Result
{

    public function __construct(
        public bool $ok,
        public int $status,
        public Model|array|Collection|null $data,
        public ?string $message = null,
        public array $errors = []
    ) {
        $this->ok = $ok;
        $this->status = $status;
        $this->data = $data;
        $this->message = $message;
        $this->errors = $errors;
    }

    public static function ok(string|null $message = null, Model|array|Collection|null $data = null, int $status = 200): self
    {
        return new self(ok: true, message: $message, data: $data, status: $status, errors: []);
    }

    public static function err(string|null $message = null, array $errors = [], int $status = 500): self
    {
        return new self(ok: false, message: $message, errors: $errors, status: $status, data: null);
    }
}
