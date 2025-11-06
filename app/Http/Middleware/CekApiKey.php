<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CekApiKey
{
    public function handle(Request $request, Closure $next)
    {
        // 1. Ambil API-KEY dari header
        $apiKey = $request->header('API-KEY');
        
        // 2. Tentukan API-KEY yang benar (sebaiknya simpan di file .env)
        // Ambil nilai dari slide Anda
        $expectedApiKey = 'ZMNBUSJUCjyNjRPK3A3oYXDUFPrgLuWoKqQvXcEWPx6Q8KzhIgbzcjW7btWvr8L7'; 

        // 3. Bandingkan
        if ($apiKey !== $expectedApiKey) {
            // Jika salah, kirim error 401 (Unauthorized)
            return response()->json([
                'message' => 'Invalid API-KEY'
            ], 401);
        }

        // 4. Jika benar, lanjutkan request ke Controller
        return $next($request);
    }
}