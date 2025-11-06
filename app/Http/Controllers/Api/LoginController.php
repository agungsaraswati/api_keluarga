<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function login(Request $request)
    {
        // Validasi request sesuai slide
        $validator = Validator::make($request->all(), [
            'user' => 'required',
            'password' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // Ambil credentials dari request
        // Kita asumsikan 'user' adalah 'email' atau 'username'
        // Sesuaikan 'email' di bawah ini jika field login Anda bukan email
        $credentials = [
            'email' => $request->user, // Ganti 'email' jika perlu (misal: 'username')
            'password' => $request->password
        ];

        // Coba autentikasi dan buat token
        // 'auth:api' -> menggunakan guard 'api' yang sudah kita set ke 'jwt'
        if (!$token = auth('api')->attempt($credentials)) {
            // Jika login gagal
            return response()->json([
                'responseDescription' => 'Login Gagal',
                'error' => 'User atau Password salah'
            ], 401);
        }

        // Jika login berhasil, kirim respons sesuai slide
        return response()->json([
            'responseDescription' => 'Sukses',
            'token' => $token
        ]);
    }
}