<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuditLoggerMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($response->isSuccessful() && in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'])) {
            $user = auth()->user();
            
            if ($user) {
                \App\Models\AuditLog::create([
                    'user_id' => $user->id,
                    'action' => $request->method(),
                    'model_type' => $request->path(),
                    'payload' => $this->filterPayload($request->all()),
                    'ip_address' => $request->ip(),
                ]);
            }
        }

        return $response;
    }

    protected function filterPayload(array $payload): array
    {
        $exclude = ['password', 'password_confirmation', 'current_password', 'photo', 'image'];
        
        return collect($payload)->except($exclude)->toArray();
    }
}
