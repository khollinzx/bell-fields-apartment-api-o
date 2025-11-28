<?php

namespace App\Http\Middleware;

use App\Models\Admin;
use App\Models\OauthAccessToken;
use App\Models\Staff;
use App\Models\User;
use App\Helpers\JsonResponseAPI;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ManageUsersAccess
{

    /**
     * Handle an incoming request.
     *
     * @param Request $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next): mixed
    {
        # set the allowed authenticated guards
        $allowedGuards = [
            'admin',
        ];
        Log::info('ManageUsersAccess '.json_encode($request->hasHeader('authorization')));
//        if(!$request->hasHeader('authorization')) return JsonResponseAPI::errorResponse("Access denied! No Authorization header was defined.", JsonResponseAPI::$BAD_REQUEST);
        $guard = $request->guard?? 'admin';//use this when using the Admin privilege access control
        if(!$guard) return JsonResponseAPI::errorResponse("Access denied! No guard passed.", JsonResponseAPI::$UNAUTHORIZED);
        if(!in_array($guard, $allowedGuards)) return JsonResponseAPI::errorResponse("Auth guard is invalid.", JsonResponseAPI::$UNAUTHORIZED);
        /**
         *
         * Switch among the guard requested and set the provider
         * accordingly using passport authentication means
         */
        switch ($guard) {
            case 'admin':
                OauthAccessToken::setAuthProvider('admins');
                break;

            default:
                OauthAccessToken::setAuthProvider('users');
                break;
        }
        return $next($request);
    }
}
