<?php

namespace App\Modules\Gamification\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AchievementRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'code' => ['required', 'string', 'max:50', 'unique:achievements,code,' . $this->route('id')],
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string'],
            'rule' => ['required', 'array'],
            'rule.type' => ['required', 'in:distance,poi_count,route'],
            'rule.value' => ['required'],
            'icon_url' => ['nullable', 'url', 'max:500'],
        ];
    }
}