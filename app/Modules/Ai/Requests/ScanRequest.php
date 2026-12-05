<?php

namespace App\Modules\Ai\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ScanRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'image' => ['required', 'image', 'max:5120'], // Maks 5MB
        ];
    }
}