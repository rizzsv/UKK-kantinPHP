<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Stan;
use Illuminate\Http\Request;

class StanController extends Controller
{
    // =====================
    // ADMIN - GET ALL STAN
    // =====================
    public function index()
    {
        return response()->json([
            'status' => true,
            'data' => Stan::with('user')->get()
        ]);
    }

    // =====================
    // ADMIN - GET STAN BY ID
    // =====================
    public function show($id)
    {
        $stan = Stan::with('user')->find($id);

        if (!$stan) {
            return response()->json([
                'status' => false,
                'message' => 'Stan tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data' => $stan
        ]);
    }

    // =====================
    // ADMIN STAN - GET OWN STAN
    // =====================
    public function me(Request $request)
    {
        $stan = Stan::where('id_user', $request->user()->id)->first();

        if (!$stan) {
            return response()->json([
                'status' => false,
                'message' => 'Stan tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data' => $stan
        ]);
    }

    // =====================
    // ADMIN STAN - UPDATE OWN STAN
    // =====================
    public function update(Request $request)
    {
        $stan = Stan::where('id_user', $request->user()->id)->first();

        if (!$stan) {
            return response()->json([
                'status' => false,
                'message' => 'Stan tidak ditemukan'
            ], 404);
        }

        $request->validate([
            'nama_stan'    => 'required',
            'nama_pemilik' => 'required',
            'telp'         => 'nullable'
        ]);

        $stan->update([
            'nama_stan'    => $request->nama_stan,
            'nama_pemilik' => $request->nama_pemilik,
            'telp'         => $request->telp
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Data stan berhasil diperbarui',
            'data' => $stan
        ]);
    }
}
