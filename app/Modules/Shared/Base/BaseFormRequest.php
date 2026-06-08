<?php

namespace App\Modules\Shared\Base;

use App\Modules\Shared\Helpers\HttpResponseHelper;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Response;

abstract class BaseFormRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public bool $withPaginationOptions = false;

    public function getPaginationOptions()
    {
        if ($this->withPaginationOptions) {
            return [
                'limit' => $this->query('limit', 20),
                'offset' => $this->query('offset', 0),
                'orderby' => $this->query('orderby', 'id'),
                'direction' => $this->query('direction', 'asc'),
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
                'direction' => 'string',
            ];
        }

        return [];
    }

    abstract public function addToValidationData(): array;

    abstract public function addToRules(): array;

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            ...$this->addToRules(),
            'with' => 'array',
            'counts' => 'array',
            'with.*' => 'alpha',
            'counts.*' => 'alpha',
            ...$this->getPaginationOptionsRules(),
        ];
    }

    public function validationData()
    {
        return array_merge($this->all(), [
            ...$this->addToValidationData(),
            'with' => $this->query('with', []),
            'counts' => $this->query('counts', []),
            ...$this->getPaginationOptions(),

        ]);
    }

    public function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(HttpResponseHelper::error(message: 'The given data was invalid.', errors: $validator->errors()->toArray(), status: Response::HTTP_UNPROCESSABLE_ENTITY));
    }

    abstract public function toDto(): BaseDto;

    public function attributes()
    {
        return [
            // 'with.*' => 'element'
        ];
    }
}
