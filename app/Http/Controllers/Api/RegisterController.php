<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Siswa;
use App\Models\Stan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    /**
     * REGISTER SISWA
     */
    public function registerSiswa(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'username'   => 'required|unique:users,username',
            'password'   => 'required|min:6',
            'nama_siswa' => 'required',
            'alamat'     => 'required',
            'telp'       => 'required'
        ], [
            'username.required'   => 'Username wajib diisi',
            'username.unique'     => 'Username sudah digunakan',
            'password.required'   => 'Password wajib diisi',
            'password.min'        => 'Password minimal 6 karakter',
            'nama_siswa.required' => 'Nama siswa wajib diisi',
            'alamat.required'     => 'Alamat wajib diisi',
            'telp.required'       => 'Nomor telepon wajib diisi'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => 'Validasi gagal',
                'errors'  => $validator->errors()
            ], 422);
        }

        DB::beginTransaction();

        try {
            $user = User::create([
                'username' => $request->username,
                'password' => Hash::make($request->password),
                'role'     => 'siswa'
            ]);

            $siswa = Siswa::create([
                'nama_siswa' => $request->nama_siswa,
                'alamat'     => $request->alamat,
                'telp'       => $request->telp,
                'foto'       => null,
                'id_user'    => $user->id
            ]);

            DB::commit();

            return response()->json([
                'status'  => true,
                'message' => 'Registrasi siswa berhasil',
                'data' => [
                    'user'  => $user,
                    'siswa' => $siswa
                ]
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status'  => false,
                'message' => 'Terjadi kesalahan pada server',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    /**
     * REGISTER STAN
     */
    public function registerStan(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'username'      => 'required|unique:users,username',
            'password'      => 'required|min:6',
            'nama_stan'     => 'required',
            'nama_pemilik'  => 'required',
            'telp'          => 'required'
        ], [
            'username.required'     => 'Username wajib diisi',
            'username.unique'       => 'Username sudah digunakan',
            'password.required'     => 'Password wajib diisi',
            'password.min'          => 'Password minimal 6 karakter',
            'nama_stan.required'    => 'Nama stan wajib diisi',
            'nama_pemilik.required' => 'Nama pemilik wajib diisi',
            'telp.required'         => 'Nomor telepon wajib diisi'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => 'Validasi gagal',
                'errors'  => $validator->errors()
            ], 422);
        }

        DB::beginTransaction();

        try {
            $user = User::create([
                'username' => $request->username,
                'password' => Hash::make($request->password),
                'role'     => 'admin_stan'
            ]);

            $stan = Stan::create([
                'nama_stan'    => $request->nama_stan,
                'nama_pemilik' => $request->nama_pemilik,
                'telp'         => $request->telp,
                'id_user'      => $user->id
            ]);

            DB::commit();

            return response()->json([
                'status'  => true,
                'message' => 'Registrasi stan berhasil',
                'data' => [
                    'user' => $user,
                    'stan' => $stan
                ]
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status'  => false,
                'message' => 'Terjadi kesalahan pada server',
                'error'   => $e->getMessage()
            ], 500);
        }
    }
}
