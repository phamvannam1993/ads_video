<?php

namespace App\Http\Middleware;

use Closure;
use App\Model\M_role;
use App\Model\M_permission;
use Auth;
use DB;
use Illuminate\Auth\Middleware\Authorize;
use Illuminate\View\View;

// vao Http/Kernel.php them
//'checkAdminLogin' => \App\Http\Middleware\checkAdminLogin::class,

class checkAdminLogin {
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        // nếu user đã đăng nhập
        if (Auth::check())
        {
            $user = Auth::user();
            if ($user->status == 'on' ){
                return $next($request);

            }
            else{
                Auth::logout();
                return redirect('');
            }
        } else
            return redirect('');

    }
}
