<?php

namespace App\Http;

use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{
    // 👇 use this array in Laravel 10/11
    protected $middlewareAliases = [
        'auth' => \App\Http\Middleware\Authenticate::class,
        // ... other aliases ...
        'role' => \App\Http\Middleware\RoleMiddleware::class, // <-- add this line
    ];
}
