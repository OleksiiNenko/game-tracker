<?php

namespace App\Http\Middleware;

use App\Repositories\UserRepository;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckUserTariff
{
    private UserRepository $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    /**
     * Handle an incoming request.
     *
     * @param  (Request)  $request  : (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $request->user()) {
            return response('Unauthorized.', Response::HTTP_UNAUTHORIZED);
        }

        $tariffStatus = $this->userRepository->getTariffStatus($user);

        if ($tariffStatus !== 'active') {
            return redirect('/payment', 301);
        }

        return $next($request);
    }
}
