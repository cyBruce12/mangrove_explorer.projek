<?php

namespace App\Modules\Auth\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterVisitorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'origin_city' => ['required', 'string', 'max:120'],
            'organization' => ['required', 'string', 'max:150'],
            'visit_purpose_id' => ['required', 'integer', 'exists:visit_purposes,id'],
            'party_size' => ['nullable', 'integer', 'min:1', 'max:50'],
            'group_members' => ['nullable', 'array'],
            'group_members.*' => ['string', 'max:120'],
        ];
    }
}