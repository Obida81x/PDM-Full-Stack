<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Dashboard authorization: `role:owner,editor` lets only those roles through.
 * A signed-in account that was deactivated meanwhile is signed out immediately.
 */
class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (!$user || !$user->active) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();

            return response()->json(['message' => 'انتهت الجلسة، سجّل الدخول من جديد.'], 401);
        }

        if (!in_array($user->role, $roles, true)) {
            return response()->json(['message' => 'ليس لديك صلاحية لهذا الإجراء.'], 403);
        }

        return $next($request);
    }
}
