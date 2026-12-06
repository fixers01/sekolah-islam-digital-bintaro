<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminIsAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $admin = User::query()->find($request->session()->get('admin_id'));

        if ($admin === null) {
            $request->session()->forget('admin_id');

            return redirect()->route('admin.login');
        }

        $request->attributes->set('admin', $admin);

        return $next($request);
    }
}
