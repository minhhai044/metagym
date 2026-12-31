<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminPhone
{
    public function handle(Request $request, Closure $next): Response
    {
        $configuredAdminPhone = (string) config('lucky_draw.admin_phone', '');
        $sessionAdminPhone = (string) $request->session()->get('admin_phone', '');
        $isAdmin = (bool) $request->session()->get('is_admin', false);

        if (! $isAdmin || $configuredAdminPhone === '' || $sessionAdminPhone !== $configuredAdminPhone) {
            return redirect()->route('admin.access')
                ->with('error', 'Vui lòng nhập đúng số điện thoại Quản trị viên để truy cập.');
        }

        return $next($request);
    }
}
