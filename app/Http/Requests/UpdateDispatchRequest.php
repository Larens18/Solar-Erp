<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateDispatchRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'bom_id' => 'required|exists:dealer_boms,id',
            'sale_order_id' => 'required|exists:sales_orders,id',
            'dispatch_date' => 'required|date',
            'dispatched_by' => 'required|exists:users,id',
            'items' => 'required|array|min:1',
            'items.*.item_id' => 'nullable|string',
            'items.*.item_name' => 'nullable|string',
            'items.*.dispatch_qty' => 'nullable|numeric|min:0',
            'items.*.bom_item_id' => 'nullable|string',
            'items.*.kit_id' => 'nullable|string',
        ];
    }
}
