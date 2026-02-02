<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Menu;

class MenuController extends Controller
{
    /**
     * GET /api/admin/menu
     * Menampilkan semua menu milik stan yang login
     */
    public function index()
{
    $stanId = auth()->user()->stan->id;

    $menus = Menu::where('id_stan', $stanId)->get();

    return response()->json([
        'status' => true,
        'data'   => $menus
    ]);
}


    /**
     * POST /api/admin/menu
     * Menambahkan menu baru
     */
    public function store(Request $request)
{
    $request->validate([
        'nama_menu' => 'required|string|max:100',
        'harga'     => 'required|numeric',
        'jenis'     => 'required|in:makanan,minuman',
        'foto'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
    ]);

    $fotoPath = null;

    if ($request->hasFile('foto')) {
        $fotoPath = $request->file('foto')->store('menu', 'public');
    }

    $menu = Menu::create([
        'nama_makanan' => $request->nama_menu,
        'harga'        => $request->harga,
        'jenis'        => $request->jenis,
        'foto'         => $fotoPath,
        'id_stan'      => auth()->user()->id_stan,
    ]);

    return response()->json([
        'status'  => true,
        'message' => 'Menu berhasil ditambahkan',
        'data'    => $menu
    ], 201);
}

    /**
     * PUT /api/admin/menu/{id}
     * Update menu
     */
    public function update(Request $request, $id)
    {
        $menu = Menu::where('id', $id)
                    ->where('id_stan', auth()->user()->id_stan)
                    ->first();

        if (!$menu) {
            return response()->json([
                'status'  => false,
                'message' => 'Menu tidak ditemukan'
            ], 404);
        }

        $request->validate([
            'nama_menu' => 'nullable|string|max:100',
            'harga'     => 'nullable|numeric',
            'jenis'     => 'nullable|in:makanan,minuman',
        ]);

        $menu->update([
            'nama_makanan' => $request->nama_menu ?? $menu->nama_makanan,
            'harga'        => $request->harga ?? $menu->harga,
            'jenis'        => $request->jenis ?? $menu->jenis,
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Menu berhasil diperbarui',
            'data'    => $menu
        ]);
    }

    /**
     * DELETE /api/admin/menu/{id}
     * Hapus menu
     */
    public function destroy($id)
    {
        $menu = Menu::where('id', $id)
                    ->where('id_stan', auth()->user()->id_stan)
                    ->first();

        if (!$menu) {
            return response()->json([
                'status'  => false,
                'message' => 'Menu tidak ditemukan'
            ], 404);
        }

        $menu->delete();

        return response()->json([
            'status'  => true,
            'message' => 'Menu berhasil dihapus'
        ]);
    }
}
