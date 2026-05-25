<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBidRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'proposed_price' => ['required', 'numeric', 'min:1', 'max:999999'],
            'estimated_delivery_time' => ['required', 'string', 'max:100'],
            'cover_letter' => ['required', 'string', 'min:50', 'max:2000'],
            'relevant_experience' => ['required', 'string', 'min:30', 'max:1500'],
        ];
    }
}
