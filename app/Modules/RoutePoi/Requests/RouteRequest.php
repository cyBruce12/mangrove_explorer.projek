<?php

namespace App\Modules\RoutePoi\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RouteRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'category' => ['nullable', 'in:edukasi,riset,ekologi'],
            'recommend_for_purpose' => ['nullable', 'integer', 'exists:visit_purposes,id'],
        ];
    }
}