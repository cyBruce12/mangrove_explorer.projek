<?php

namespace App\Modules\Auth\Controllers;

use App\Modules\Auth\Resources\VisitorResource;
use App\Traits\ApiResponse;
use Illuminate\Routing\Controller;

class MeController extends Controller
{
    use ApiResponse;

    public function show()
    {
        return $this->success(new VisitorResource(auth()->user()));
    }
}