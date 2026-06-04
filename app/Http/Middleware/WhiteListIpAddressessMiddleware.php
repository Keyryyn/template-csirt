<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WhiteListIpAddressessMiddleware
{

    public $whitelistIps = [
        '127.0.0.1',
<<<<<<< HEAD
        '172.18.0.1'
=======
        '172.21.0.1'
>>>>>>> 6640bf0352ba743f49d665e6d1d9a6f053bf23d2
    ];

    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        $clientIp = $request->getClientIp();
<<<<<<< HEAD
        
=======

>>>>>>> 6640bf0352ba743f49d665e6d1d9a6f053bf23d2
        Log::info('=== WhiteList IP Check ===');
        Log::info('Client IP: ' . $clientIp);
        Log::info('Whitelist IPs: ' . json_encode($this->whitelistIps));
        Log::info('X-Forwarded-For Header: ' . ($request->header('X-Forwarded-For') ?? 'Not Set'));
        Log::info('Server IP: ' . $request->server('SERVER_ADDR'));
        Log::info('Remote Addr: ' . $request->server('REMOTE_ADDR'));
        Log::info('IP Match Result: ' . (in_array($clientIp, $this->whitelistIps) ? 'ALLOWED' : 'BLOCKED'));
        Log::info('========================');
<<<<<<< HEAD
        
=======

>>>>>>> 6640bf0352ba743f49d665e6d1d9a6f053bf23d2
        if (!in_array($clientIp, $this->whitelistIps)) {
            Log::warning('Access denied for IP: ' . $clientIp);
            return redirect()->route('home');
        }
        return $next($request);
    }
}
