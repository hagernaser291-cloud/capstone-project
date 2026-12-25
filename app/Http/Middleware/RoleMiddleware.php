<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(
        Request $request,
        Closure $next,
        string ...$roles
    ): Response
    {
        // التحقق من تسجيل الدخول
        if (!Auth::check()) {
            return redirect()->route('ui.login');
        }

        $user = Auth::user();

        // التحقق من أن الحساب نشط
        if (!$user->is_active) {

            Auth::logout();

            $request->session()->invalidate();

            $request->session()->regenerateToken();

            return redirect()
                ->route('ui.login')
                ->withErrors([
                    'email' => 'هذا الحساب غير نشط.'
                ]);
        }

        // التحقق من صلاحية المستخدم
        if (!in_array($user->role, $roles, true)) {

            abort(403, 'ليس لديك صلاحية للوصول إلى هذه الصفحة.');

        }

        return $next($request);
    }
}