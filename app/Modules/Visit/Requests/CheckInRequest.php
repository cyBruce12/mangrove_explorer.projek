<?php

namespace App\Modules\Visit\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CheckInRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'qr_token' => ['required', 'string'],
            'party_size' => ['nullable', 'integer', 'min:1', 'max:50'],
            'group_members' => ['nullable', 'array'],
            'group_members.*' => ['string', 'max:120'],
            'position' => ['nullable', 'array'],
            'position.lat' => ['required_with:position', 'numeric', 'between:-90,90'],
            'position.lng' => ['required_with:position', 'numeric', 'between:-180,180'],
            'position.accuracy_m' => ['nullable', 'numeric'],
            'device' => ['nullable', 'array'],
            'client_package_version' => ['nullable', 'integer'],
        ];
    }
}