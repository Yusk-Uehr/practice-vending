<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SearchProductRequest extends FormRequest
{
    public function authorize() {
        return true;
    }

    public function rules() {
        return [
            'product_name' => 'nullable|string',
            'company_id' => 'nullable|integer|exists:companies,id',
        ];
    }
}
