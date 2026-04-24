<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\tb_kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class KategoriController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kategoris = tb_kategori::all(); // untuk memanggil semua isi tb_kategori

        return response()->json(['success' => true, 'data' => $kategoris], 200); // < sespon dari api ketika pemanggilan sukses dan data ditampilkan berupa json
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) // mempunyai parameter request yang berisi inputan data
    {
        // gunakan validator untuk verivikasi data agar sesuai yang dinginkan
        $validator = Validator::make($request->all(), [
            'nama_kategori' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);
        // jika fail akan menampilkan error 422
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }
        // jika data sesuai akan dipost ke dalam model dan menampilkan sukses
        $kategori = tb_kategori::create($request->all());

        return response()->json(['success' => true, 'data' => $kategori], 201);

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id) // mempunyai parameter id yang berisi id data
    {
        $kategori = tb_kategori::find($id); // <akan mencari id di tabel dengan paramater id
        if (! $kategori) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        } // <jika tidak ada maka error notfound

        return response()->json(['success' => true, 'data' => $kategori], 200); // <jika ada maka sukses dan data ditampilkan
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id) // mempunyai parameter request yang berisi inputan data dan id
    {
        // gunakan validator untuk verivikasi data agar sesuai yang dinginkan
        $validator = Validator::make($request->all(), [
            'nama_kategori' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);
        // jika fail akan menampilkan error 422
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }
        // mencaria data sesuai parameter id
        $kategori = tb_kategori::find($id);
        if (! $kategori) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }
        // jika berhasil dicari data akan diupdate dengan parameter request
        $kategori->update($request->all());

        return response()->json(['success' => true, 'data' => $kategori], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id) // mempunyai parameter id yang berisi id data
    {
        // mencaria data sesuai parameter id
        $kategori = tb_kategori::find($id);
        if (! $kategori) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }
        // jika datanya sesuai akan didelete
        $kategori->delete();

        return response()->json(['success' => true, 'message' => 'Berhasil dihapus'], 200);
    }
}
