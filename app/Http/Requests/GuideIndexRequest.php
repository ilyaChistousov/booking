<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GuideIndexRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'min_experience' => ['sometimes', 'integer', 'between:1,100'],
        ];
    }
}
