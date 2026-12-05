<?php

namespace App\Modules\Visit\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SyncRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'visit_uid' => ['required', 'uuid', 'exists:visit_sessions,uuid'],
            'locations' => ['nullable', 'array', 'max:500'],
            'locations.*.client_uid' => ['nullable'],
            'locations.*.client_uuid' => ['nullable'],
            'locations.*.lat' => ['required', 'numeric', 'between:-90,90'],
            'locations.*.lng' => ['required', 'numeric', 'between:-180,180'],
            'locations.*.accuracy_m' => ['nullable', 'numeric'],
            'locations.*.snapped_progress_m' => ['nullable', 'integer'],
            'locations.*.recorded_at' => ['required'],
            
            'poi_visits' => ['nullable', 'array', 'max:50'],
            'poi_visits.*.client_uid' => ['nullable'],
            'poi_visits.*.client_uuid' => ['nullable'],
            'poi_visits.*.poi_code' => ['required', 'string'],
            'poi_visits.*.visited_at' => ['required'],
        ];
    }
}
