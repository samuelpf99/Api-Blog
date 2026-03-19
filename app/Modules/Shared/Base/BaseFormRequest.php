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
    public $withPaginationOptions = false;

    public function getPaginationOptions()
    {
        if ($this->withPaginationOptions) {
            return [
                'limit' => $this->query('limit', 20),
                'offset' => $this->query('offset', 0),
                'orderby' => $this->query('orderby', 'id'),
                'direction' => $this->query('direction', 'asc')
            ];
        }
        return [];
    }
    public function getPaginationOptionsRules()
    {
        if ($this->withPaginationOptions) {
            return [
                'limit' => 'integer',
                'offset' => 'integer',
                'orderby' => 'string',
                'direction' => 'string'
            ];
        }
        return [];
    }
    public function addToValidationData()
    {
        return [];
    }
    public function addToRules()
    {
        return [];
    }
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            ...$this->addToRules(),
            'with' => 'array',
            'counts' => 'array',
            ...$this->getPaginationOptionsRules()
        ];
    }
    
    public function validationData()
    {
        return array_merge($this->all(), [
            ...$this->addToValidationData(),
            'with' => $this->query('with', []),
            'counts' => $this->query('counts', []),
            ...$this->getPaginationOptions()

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
