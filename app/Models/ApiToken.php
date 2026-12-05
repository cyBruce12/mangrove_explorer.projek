<?php

namespace App\Models;

use Laravel\Sanctum\PersonalAccessToken as SanctumPersonalAccessToken;

class ApiToken extends SanctumPersonalAccessToken
{
    protected $table = 'api_tokens';
}