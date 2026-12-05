<?php

namespace App\Modules\Admin\Controllers;

use App\Modules\Admin\Services\SettingsService;
use App\Traits\ApiResponse;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    use ApiResponse;

    public function __construct(
        protected SettingsService $service
    ) {}

    public function index()
    {
        return $this->success($this->service->getAll());
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'key' => ['required', 'string', 'max:100'],
            'value' => ['required'],
            'is_secret' => ['boolean'],
        ]);

        $setting = $this->service->set(
            $validated['key'],
            $validated['value'],
            auth()->id(),
            $validated['is_secret'] ?? false
        );

        return $this->success($setting);
    }
}