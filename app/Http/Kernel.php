<?php

namespace App\Http;

use App\Http\Middleware\RoleMiddleware;
use App\Http\Middleware\SetLocaleFromSession;
use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{
    protected $middlewareAliases = [
        'role' => RoleMiddleware::class,
        'locale' => SetLocaleFromSession::class,
    ];
}
