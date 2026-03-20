<?php

namespace App\Modules\User\Requests;

use App\Modules\Shared\Base\BaseFormRequest;
use App\Modules\User\Dto\UserGetAllDto;
use App\Modules\User\Dto\UserGetDto;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class UserGetAllRequest extends BaseFormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public $withPaginationOptions = true;

    public function addToValidationData()
    {
        return [
            'name' => $this->query('name', null),
            'email' => $this->query('email', null),
            'email_verified_at' => $this->query('email_verified_at', null),
            'state' => $this->query('state', null),
            'created_at' => $this->query('created_at', null),
            'updated_at' => $this->query('updated_at', null),
        ];
    }
    public function addToRules()
    {
        return [
            'name' => 'string|nullable',
            'email' => 'email|nullable',
            'email_verified_at' => 'date|nullable',
            'state' => 'string|nullable',
            'created_at' => 'date|nullable',
            'updated_at' => 'date|nullable',
        ];
    }

    public function toDto(): UserGetAllDto
    {
        return UserGetAllDto::fromRequest($this->validated());
    }
}
