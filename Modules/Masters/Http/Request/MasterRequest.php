<?php

namespace Modules\Masters\Http\Request;
use Illuminate\Foundation\Http\FormRequest;

class MasterRequest extends FormRequest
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
            'name' => 'required|min:3|max:20|alpha',
            'nat_code' => 'required|regex:/^[0-9]{10}$/',
            'pay' => 'required|numeric',
            'phone' => 'required|numeric',
            'degree' => 'required|alpha',
            'paycart' => 'required|numeric',
            'address' => 'required'
        ];
    }
}
