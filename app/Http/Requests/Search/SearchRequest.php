<?php

namespace App\Http\Requests\Search;

use Illuminate\Foundation\Http\FormRequest;

class SearchRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'query' => 'nullable|string|regex:/^(?!-)[^0-9]+$/',
            'page' => 'nullable|integer|min:1',
            'perPage' => 'nullable|integer|min:1|max:100'
        ];
    }
}