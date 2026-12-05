<?php

namespace App\Modules\Admin\Controllers;

use App\Models\User;
use App\Models\Role;
use App\Modules\Auth\Resources\VisitorResource;
use App\Traits\ApiResponse;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class StaffAdminController extends Controller
{
    use ApiResponse;

    public function index()
    {
        $staff = User::with('role:id,code,name')
            ->whereHas('role', fn($q) => $q->whereIn('code', ['ranger', 'admin', 'super_admin']))
            ->orderBy('name')
            ->paginate(20);

        return $this->success(VisitorResource::collection($staff));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:10', 'uncompromised'],
            'role_code' => ['required', 'in:ranger,admin,super_admin'],
        ]);

        $role = Role::where('code', $validated['role_code'])->firstOrFail();

        $staff = User::create([
            'uuid' => (string) Str::uuid(),
            'role_id' => $role->id,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'password' => Hash::make($validated['password']),
            'status' => 'active',
        ]);

        return $this->success(new VisitorResource($staff), ['message' => 'Staf baru berhasil dibuat.'], 201);
    }

    public function update(Request $request, int $id)
    {
        $staff = User::findOrFail($id);
        
        $validated = $request->validate([
            'name' => ['sometimes', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:20'],
            'role_code' => ['sometimes', 'in:ranger,admin,super_admin'],
        ]);

        if (isset($validated['role_code'])) {
            $role = Role::where('code', $validated['role_code'])->firstOrFail();
            $validated['role_id'] = $role->id;
            unset($validated['role_code']);
        }

        $staff->update($validated);
        return $this->success(new VisitorResource($staff));
    }
}