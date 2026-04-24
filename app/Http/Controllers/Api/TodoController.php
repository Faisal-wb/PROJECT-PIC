<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\tb_todo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TodoController extends Controller
{
    // /api/todo
    public function index()
    {
        $todos = tb_todo::with('kategori')->get();

        return response()->json([
            'success' => true,
            'data' => $todos,
        ], 200);
    }

    // /api/todo
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'judul' => 'required|string|max:255',
            'kategori_id' => 'required|exists:tb_kategoris,id',
            'deskripsi' => 'nullable|string',
            'status' => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $todo = tb_todo::create($request->all());

        return response()->json([
            'success' => true,
            'data' => $todo,
        ], 201);
    }

    // GET /api/todo/{id}
    public function show(string $id)
    {
        $todo = tb_todo::with('kategori')->find($id);

        if (! $todo) {
            return response()->json([
                'message' => 'Data tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $todo,
        ], 200);
    }

    // PUT /api/todo/{id}
    public function update(Request $request, string $id)
    {
        $validator = Validator::make($request->all(), [
            'judul' => 'required|string|max:255',
            'kategori_id' => 'required|exists:tb_kategoris,id',
            'deskripsi' => 'nullable|string',
            'status' => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $todo = tb_todo::find($id);

        if (! $todo) {
            return response()->json([
                'message' => 'Data tidak ditemukan',
            ], 404);
        }

        $todo->update($request->all());

        return response()->json([
            'success' => true,
            'data' => $todo,
        ], 200);
    }

    // DELETE /api/todo/{id}
    public function destroy(string $id)
    {
        $todo = tb_todo::find($id);

        if (! $todo) {
            return response()->json([
                'message' => 'Data tidak ditemukan',
            ], 404);
        }

        $todo->delete();

        return response()->json([
            'success' => true,
            'message' => 'Berhasil dihapus',
        ], 200);
    }
}
