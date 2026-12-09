<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
{
    public function authorize() {
        return true;
    }

    public function rules() {
        return [
            'product_name' => 'required',
            'company_id' => 'required|exists:companies,id',
            'price' => 'required|integer|min:0',
            'stock' => 'required|integer|min:0',
            'comment' => 'nullable',
            'img_path' => 'nullable|image',
        ];
    }
}
