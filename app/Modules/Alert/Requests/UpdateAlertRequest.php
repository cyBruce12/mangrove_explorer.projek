<?php

namespace App\Modules\Alert\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAlertRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'action' => ['required', 'in:acknowledge,resolve,dispatch'],
            'note' => ['nullable', 'string', 'max:500'],
        ];
    }
}