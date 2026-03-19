<?php

namespace App\Modules\Shared\Base;

use App\Modules\User\Dto\UserGetDto;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

abstract class BaseFormRequest extends FormRequest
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
            'with' => 'array',
            'counts' => 'array',
            'limit' => 'integer',
            'offset' => 'integer',
            'orderby' => 'string',
            'direction' => 'string'
        ];
    }
    public function validationData()
    {
        return array_merge($this->all(), [
            'id' => $this->route('id') ?? null,
            'with' => $this->query('with', []),
            'counts' => $this->query('counts', []),
            'limit' => $this->query('limit', 20),
            'offset' => $this->query('offset', 0),
            'orderby' => $this->query('orderby', 'id'),
            'direction' => $this->query('direction', 'asc')

        ]);
    }
    public function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json(['success' => false, 'errors' => $validator->errors()], 422));
    }
    abstract public function toDto(): BaseDto;
    public function messages()
    {
        return ['id' => 'Is not the correct format'];
    }
}
