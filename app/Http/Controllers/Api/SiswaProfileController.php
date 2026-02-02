<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SiswaProfileController extends Controller
{
    // GET profile siswa
    public function me(Request $request)
    {
        return response()->json([
            'status' => true,
            'data' => $request->user()->load('siswa')
        ]);
    }

    // UPDATE profile siswa
    public function update(Request $request)
    {
        $user = $request->user();
        $siswa = $user->siswa;

        $validator = Validator::make($request->all(), [
            'nama_siswa' => 'required',
            'alamat'     => 'required',
            'telp'       => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $siswa->update($request->only([
            'nama_siswa',
            'alamat',
            'telp'
        ]));

        return response()->json([
            'status' => true,
            'message' => 'Profile berhasil diperbarui',
            'data' => $siswa
        ]);
    }
}
