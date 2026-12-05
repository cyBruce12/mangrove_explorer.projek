<?php

namespace App\Modules\Auth\Services;

use App\Models\Role;
use App\Modules\Auth\Repositories\UserRepository;
use Illuminate\Support\Facades\DB;

class AuthVisitorService
{
    public function __construct(
        protected UserRepository $userRepository
    ) {}

    public function register(array $data): array
    {
        return DB::transaction(function () use ($data) {
            $visitorRole = Role::where('code', 'visitor')->firstOrFail();
            
            $user = $this->userRepository->createVisitor($data, $visitorRole->id);

            // Buat token Sanctum (berlaku 30 hari)
            $token = $user->createToken('visitor-token', ['visitor.*'], now()->addDays(30))->plainTextToken;

            return [
                'user' => $user,
                'token' => $token,
            ];
        });
    }
}