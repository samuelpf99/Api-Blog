<?php

namespace App\Modules\User\Requests;

use Illuminate\Foundation\Http\FormRequest;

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
            'relations' => 'array|nullable',
            'counts' => 'array|nullable'
        ];
    }
    protected function prepareForValidation()
    {
        $this->mergeIfMissing([
            'relations' => 'array|nullable',
            'counts' => 'array|nullable'
        ]);
    }
}
