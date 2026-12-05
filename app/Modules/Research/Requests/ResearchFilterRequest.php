<?php

namespace App\Modules\Research\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ResearchFilterRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
            'route_id' => ['nullable', 'integer', 'exists:routes,id'],
        ];
    }
}