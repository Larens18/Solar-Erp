<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BrandUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // $this->brand refers to the ID in the URL /brands/{brand}
        // $this->brand URL se ID nikalta hai (e.g., /brands/1)
        $brandId = $this->route('brand')->id ?? $this->brand;

        return [
            'name'   => 'required|string|max:255|unique:brands,name,' . $brandId,
            'remark' => 'nullable|string|max:500',
        ];
    }
}
