<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function me(Request $request)
    {
        $user = $request->user();

        if ($user->role === 'siswa') {
            return response()->json([
                'status' => true,
                'role'   => 'siswa',
                'data'   => $user->load('siswa')
            ]);
        }

        if ($user->role === 'admin_stan') {
            return response()->json([
                'status' => true,
                'role'   => 'admin_stan',
                'data'   => $user->load('stan')
            ]);
        }

        return response()->json([
            'status' => false,
            'message' => 'Role tidak dikenali'
        ], 403);
    }
}
