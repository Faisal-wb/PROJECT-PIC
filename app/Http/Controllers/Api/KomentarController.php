<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Komentar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class KomentarController extends Controller
{
    public function index()
    {
        $komentars = Komentar::with(['user', 'informasi', 'admin'])->get();

        return response()->json(['success' => true, 'data' => $komentars], 200);
    }

    public function show(string $id)
    {
        $komentar = Komentar::with(['user', 'informasi', 'admin'])->find($id);

        if (! $komentar) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        return response()->json(['success' => true, 'data' => $komentar], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'isi_komen' => 'required|string',
            'tanggal' => 'required|date',
            'id_user' => 'required|exists:users,id',
            'id_info' => 'required|exists:informasis,id_info',
            'id_admin' => 'required|exists:admins,id_admin',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $komentar = Komentar::create($request->all());

        return response()->json(['success' => true, 'data' => $komentar], 201);
    }
}
