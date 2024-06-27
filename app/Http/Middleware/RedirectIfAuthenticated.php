php salah hehe

namespace App\Http\Middleware;

use Closure;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next): Response
    {   
        $guards = empty($guards) ? [null] : $guards;

    foreach ($guards as $guard) {


        if (Auth::guard($guard)->check()) {
            // Jika pengguna sudah terautentikasi, arahkan ke halaman /home
            return redirect(RouteServiceProvider::HOME);
        }
    }
        return $next($request);
    }
}
