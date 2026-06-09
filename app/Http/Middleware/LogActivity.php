<?php

namespace App\Http\Middleware;

use App\Models\ActivityLog;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LogActivity
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (auth()->check() && $request->method() !== 'GET') {
            $action = $request->method() . ' ' . $request->path();
            $description = $this->getActionDescription($request);

            ActivityLog::log($action, $description);
        }

        return $response;
    }

    private function getActionDescription(Request $request): ?string
    {
        $method = $request->method();
        $path = $request->path();

        if (str_contains($path, 'login')) return 'User logged in';
        if (str_contains($path, 'logout')) return 'User logged out';
        if (str_contains($path, 'driver')) return match(true) {
            $method === 'POST' => 'Created a new driver',
            $method === 'PUT' || $method === 'PATCH' => 'Updated driver information',
            $method === 'DELETE' => 'Deleted a driver',
            default => null,
        };
        if (str_contains($path, 'customer')) return match(true) {
            $method === 'POST' => 'Created a new customer',
            $method === 'PUT' || $method === 'PATCH' => 'Updated customer information',
            $method === 'DELETE' => 'Deleted a customer',
            default => null,
        };
        if (str_contains($path, 'ride')) return match(true) {
            $method === 'POST' => 'Created a new ride booking',
            $method === 'PUT' || $method === 'PATCH' => 'Updated ride information',
            $method === 'DELETE' => 'Deleted a ride',
            default => null,
        };

        return null;
    }
}
