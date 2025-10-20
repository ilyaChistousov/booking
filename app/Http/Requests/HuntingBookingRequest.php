<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class HuntingBookingRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'tour_name' => ['required', 'string'],
            'hunter_name' => ['required', 'string'],
            'guide_id' => ['required', 'integer', 'exists:guides,id'],
            'date' => ['required', 'date'],
            'participants_count' => ['required', 'integer', 'min:1', 'max:10'],
        ];
    }
}
