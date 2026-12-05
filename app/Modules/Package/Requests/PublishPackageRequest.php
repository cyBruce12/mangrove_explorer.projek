<?php

namespace App\Modules\Package\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PublishPackageRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'route_id' => ['nullable', 'exists:routes,id'],
        ];
    }
}