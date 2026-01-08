<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PoliceAuth
{// app/Http/Middleware/PoliceAuth.php
use Illuminate\Support\Facades\Session;

public function handle($request, Closure $next)
{
    if (!Session::has('police_logged_in')) {
        return redirect('/police/login');
    }
    return $next($request);
}

}

