<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Informasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class InformasiController extends Controller
{
    public function index()
    {
        $informasis = Informasi::all();

        return response()->json(['success' => true, 'data' => $informasis], 200);
    }

    public function show(string $id)
    {
        $informasi = Informasi::find($id);

        if (! $informasi) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        return response()->json(['success' => true, 'data' => $informasi], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'judul' => 'required|string|max:255',
            'isi_info' => 'required|string',
            'tanggal' => 'required|date',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $informasi = Informasi::create($request->all());

        return response()->json(['success' => true, 'data' => $informasi], 201);
    }

    public function update(Request $request, string $id)
    {
        $validator = Validator::make($request->all(), [
            'judul' => 'required|string|max:255',
            'isi_info' => 'required|string',
            'tanggal' => 'required|date',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $informasi = Informasi::find($id);

        if (! $informasi) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        $informasi->update($request->all());

        return response()->json(['success' => true, 'data' => $informasi], 200);
    }

    public function destroy(string $id)
    {
        $informasi = Informasi::find($id);

        if (! $informasi) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        $informasi->delete();

        return response()->json(['success' => true, 'message' => 'Berhasil dihapus'], 200);
    }
}
