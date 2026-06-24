<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EncryptionMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 0. Skip for CORS preflight (OPTIONS)
        if ($request->isMethod('OPTIONS')) {
            return $next($request);
        }

        $security = new \App\Services\SecurityService();

        // 1. Decrypt Request if JSON is provided with encryption headers
        if ($request->isJson() && $request->has(['payload', 'iv', 'salt'])) {
            $decrypted = $security->decrypt(
                $request->input('payload'),
                $request->input('iv'),
                $request->input('salt')
            );
            
            if ($decrypted) {
                $request->merge($decrypted);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid encryption payload'
                ], 400);
            }
        }

        // 2. Process Response
        $response = $next($request);

        // 3. Encrypt Response JSON
        $content = $response->getContent();
        if ($content) {
            $data = json_decode($content, true);
            if ($data && (isset($data['success']) || isset($data['data']))) { // only encrypt our structured responses
                $encrypted = $security->encrypt($data);
                return response()->json($encrypted);
            }
        }

        return $response;
    }
}
