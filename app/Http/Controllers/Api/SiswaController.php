<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SiswaController extends Controller
{
    // GET semua siswa
    public function index()
    {
        return response()->json([
            'status' => true,
            'data' => Siswa::with('user')->get()
        ]);
    }

    // GET detail siswa
    public function show($id)
    {
        $siswa = Siswa::with('user')->find($id);

        if (!$siswa) {
            return response()->json([
                'status' => false,
                'message' => 'Siswa tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data' => $siswa
        ]);
    }

    // POST tambah siswa
    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|unique:users,username',
            'password' => 'required|min:6',
            'nama_siswa' => 'required',
            'alamat' => 'nullable',
            'telp' => 'nullable'
        ]);

        $user = User::create([
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role' => 'siswa'
        ]);

        $siswa = Siswa::create([
            'id_user' => $user->id,
            'nama_siswa' => $request->nama_siswa,
            'alamat' => $request->alamat,
            'telp' => $request->telp
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Siswa berhasil ditambahkan',
            'data' => $siswa
        ], 201);
    }

    // PUT update siswa (oleh admin)
    public function update(Request $request, $id)
    {
        $siswa = Siswa::find($id);

        if (!$siswa) {
            return response()->json([
                'status' => false,
                'message' => 'Siswa tidak ditemukan'
            ], 404);
        }

        $request->validate([
            'nama_siswa' => 'required',
            'alamat' => 'nullable',
            'telp' => 'nullable'
        ]);

        $siswa->update($request->only('nama_siswa', 'alamat', 'telp'));

        return response()->json([
            'status' => true,
            'message' => 'Data siswa berhasil diperbarui',
            'data' => $siswa
        ]);
    }

    // DELETE siswa
    public function destroy($id)
    {
        $siswa = Siswa::find($id);

        if (!$siswa) {
            return response()->json([
                'status' => false,
                'message' => 'Siswa tidak ditemukan'
            ], 404);
        }

        User::where('id', $siswa->id_user)->delete();
        $siswa->delete();

        return response()->json([
            'status' => true,
            'message' => 'Siswa berhasil dihapus'
        ]);
    }
}
