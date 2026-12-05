<?php

namespace App\Modules\Visit\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SosRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'client_uuid' => ['required', 'uuid'],
            'visit_uid' => ['required', 'uuid', 'exists:visit_sessions,uuid'],
            'location' => ['required', 'array'],
            'location.lat' => ['required', 'numeric', 'between:-90,90'],
            'location.lng' => ['required', 'numeric', 'between:-180,180'],
            'location.accuracy_m' => ['nullable', 'numeric'],
            'category' => ['nullable', 'in:injury,lost,tidal,other'],
            'message' => ['nullable', 'string', 'max:500'],
        ];
    }
}