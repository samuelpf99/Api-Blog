<?php

namespace App\Modules\User\Requests;

use App\Modules\User\Dto\UserGetDto;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class UserGetRequest extends FormRequest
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
    public function rules(): array
    {
        return [
            'id' => 'required|integer|exists:users,id',
            'with' => 'array|nullable',
            'counts' => 'array|nullable',
            'limit' => 'integer|nullable',
            'offset' => 'integer|nullable',
            'orderby' => 'string|nullable',
            'direction' => 'string|nullable'
        ];
    }
    public function validationData()
    {
        return array_merge($this->all(), [
            'id' => $this->route('id') ?? null,
            'with' => $this->query('with', []),
            'counts' => $this->query('counts', []),
            'limit' => $this->query('limit', null),
            'offset' => $this->query('offset', null),
            'orderby' => $this->query('orderby', null),
            'direction' => $this->query('direction', null)

        ]);
    }
    public function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json(['success' => false, 'errors' => $validator->errors()], 422));
    }
    public function toDto(): UserGetDto
    {
        return UserGetDto::fromRequest($this->validated());
    }
    public function messages()
    {
        return ['id' => 'Is not de correct format'];
    }
}
