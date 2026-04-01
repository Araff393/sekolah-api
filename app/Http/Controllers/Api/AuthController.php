<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    /**
     * Mengatur middleware untuk memproteksi method di controller ini.
     */
    public function __construct()
    {
        // Semua fungsi di sini wajib login, kecuali 'login' dan 'register'. 
        $this->middleware('auth:api', ['except' => ['login', 'register']]);
    }

    /**
     * Menangani proses login dan pembuatan token JWT.
     */
    public function login(Request $request)
    {
        // 1. Validasi input username dan password
        $validator = Validator::make($request->all(), [
            'username' => 'required',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            return $this->failedResponse($validator->errors(), 422);
        }

        // 2. Mengambil kredensial
        $credentials = $request->only('username', 'password');

        // 3. Cek kredensial ke database dan generate token 
        if (!$token = auth()->attempt($credentials)) {
            return $this->failedResponse('Username atau password salah!', 401);
        }

        // 4. Jika berhasil, kirim response beserta tokennya
        return response()->json([
            'status' => true,
            'message' => 'Logged in.',
            'token' => $token
        ]);
    }

    /**
     * Fungsi pembantu untuk response sukses.
     */
    private function success($data, $statusCode, $message = 'success')
    {
        return response()->json([
            'status' => true,
            'message' => $message,
            'data' => $data,
            'status_code' => $statusCode
        ], $statusCode);
    }

    /**
     * Fungsi pembantu untuk response gagal.
     */
    private function failedResponse($message, $statusCode)
    {
        return response()->json([
            'status' => false,
            'message' => $message,
            'data' => null,
            'status_code' => $statusCode
        ], $statusCode);
    }
}