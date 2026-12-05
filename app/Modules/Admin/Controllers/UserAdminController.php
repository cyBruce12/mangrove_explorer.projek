<?php

namespace App\Modules\Admin\Controllers;

use App\Models\User;
use App\Modules\Auth\Resources\VisitorResource;
use App\Traits\ApiResponse;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;

class UserAdminController extends Controller
{
    use ApiResponse;

    public function index(Request $request)
    {
        $users = User::with('role:id,code,name')
            ->when($request->role, fn($q, $r) => $q->whereHas('role', fn($rq) => $rq->where('code', $r)))
            ->when($request->search, fn($q, $s) => $q->where('name', 'like', "%{$s}%"))
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return $this->success(VisitorResource::collection($users));
    }

    public function update(Request $request, int $id)
    {
        $user = User::findOrFail($id);
        
        $validated = $request->validate([
            'status' => ['required', 'in:active,suspended'],
        ]);

        $user->update(['status' => $validated['status']]);

        return $this->success(new VisitorResource($user), ['message' => "Status pengguna diubah menjadi {$validated['status']}."]);
    }
}