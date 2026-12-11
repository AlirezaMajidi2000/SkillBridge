<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckUserIsActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user || (int) $user->is_active !== 1) {
            abort(403, 'حساب کاربری شما غیرفعال است. لطفاً با مدیریت تماس بگیرید.');
        }

        return $next($request);
    }
}
