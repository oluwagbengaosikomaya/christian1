<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class LogSuspiciousActivity
{
    /**
     * Suspicious patterns to detect
     */
    protected $suspiciousPatterns = [
        '/union.*select/i',
        '/select.*from/i',
        '/insert.*into/i',
        '/delete.*from/i',
        '/drop.*table/i',
        '/<script/i',
        '/javascript:/i',
        '/onerror=/i',
        '/onload=/i',
        '/\.\.\//',
        '/\.\.\\\\/',
    ];

    /**
     * Handle an incoming request and log suspicious activity.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $suspicious = false;
        $detectedPatterns = [];

        // Check all input for suspicious patterns
        foreach ($request->all() as $key => $value) {
            if (is_string($value)) {
                foreach ($this->suspiciousPatterns as $pattern) {
                    if (preg_match($pattern, $value)) {
                        $suspicious = true;
                        $detectedPatterns[] = $pattern;
                    }
                }
            }
        }

        // Log suspicious activity
        if ($suspicious) {
            Log::warning('Suspicious activity detected', [
                'ip' => $request->ip(),
                'url' => $request->fullUrl(),
                'method' => $request->method(),
                'user_agent' => $request->userAgent(),
                'patterns' => $detectedPatterns,
                'input' => $request->except(['password', 'password_confirmation']),
                'timestamp' => now(),
            ]);

            // Optionally block the request
            // return response()->json(['error' => 'Forbidden'], 403);
        }

        return $next($request);
    }
}
