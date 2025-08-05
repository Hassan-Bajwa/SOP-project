<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SupplierRequest extends FormRequest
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
                 "name"=>"required|max:200",
                 "email"=>"required|email|unique:suppliers",
                 "region"=>"required",
                 "vat_number"=>"required",
        ];
        // If it's an update, exclude current supplier ID from the unique check
        if ($this->method() === 'PUT' || $this->method() === 'PATCH') {
            $rules['email'] = 'required|email|unique:suppliers,email,' . $supplierId;
        }
        return $rules;
    }
}
