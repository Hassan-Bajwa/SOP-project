<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PurchaseOrderRequest extends FormRequest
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
            'supplier_id' => ['required', 'exists:suppliers,id'], 
             "order_no" => [
             'required',
             Rule::unique('purchase_orders')->where(function ($query)  {
                return $query->where('supplier_id', $this->input('supplier_id'));
            }),
           ],
            "status"=>"required|in:W,P,A,R",
            "total_amount"=>"required",
            'order_items' => 'required|array|min:1',
            'order_items.*.sku' => 'required|string|min:1',
            'order_items.*.description' => 'required|string',
            'order_items.*.qty' => 'required|integer|min:1',
            'order_items.*.unit_price' => 'required|numeric|min:0',
        ];
    }
}
