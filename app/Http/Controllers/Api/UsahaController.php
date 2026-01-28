<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Usaha;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UsahaController extends Controller
{
    // Get usaha milik user yang login
    public function index(Request $request)
    {
        $usaha = Usaha::where('user_id', $request->user()->id)->first();

        return response()->json([
            'success' => true,
            'data' => $usaha
        ], 200);
    }

    // Create usaha baru
    public function store(Request $request)
    {
        // Cek apakah user sudah punya usaha
        $existingUsaha = Usaha::where('user_id', $request->user()->id)->first();
        if ($existingUsaha) {
            return response()->json([
                'success' => false,
                'message' => 'Anda sudah memiliki data usaha'
            ], 400);
        }

        $validator = Validator::make($request->all(), [
            'nama_usaha' => 'required|string|max:255',
            'jenis_usaha' => 'required|string|max:255',
            'alamat' => 'required|string',
            'no_telp' => 'required|string|max:20',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $usaha = Usaha::create([
            'user_id' => $request->user()->id,
            'nama_usaha' => $request->nama_usaha,
            'jenis_usaha' => $request->jenis_usaha,
            'alamat' => $request->alamat,
            'no_telp' => $request->no_telp,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data usaha berhasil ditambahkan',
            'data' => $usaha
        ], 201);
    }

    // Update usaha
    public function update(Request $request, $id)
    {
        $usaha = Usaha::where('id', $id)
                      ->where('user_id', $request->user()->id)
                      ->first();

        if (!$usaha) {
            return response()->json([
                'success' => false,
                'message' => 'Data usaha tidak ditemukan'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'nama_usaha' => 'required|string|max:255',
            'jenis_usaha' => 'required|string|max:255',
            'alamat' => 'required|string',
            'no_telp' => 'required|string|max:20',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $usaha->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Data usaha berhasil diupdate',
            'data' => $usaha
        ], 200);
    }

    // Delete usaha
    public function destroy(Request $request, $id)
    {
        $usaha = Usaha::where('id', $id)
                      ->where('user_id', $request->user()->id)
                      ->first();

        if (!$usaha) {
            return response()->json([
                'success' => false,
                'message' => 'Data usaha tidak ditemukan'
            ], 404);
        }

        $usaha->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data usaha berhasil dihapus'
        ], 200);
    }

    // Get semua usaha (untuk admin)
    public function getAllUsaha()
    {
        $usaha = Usaha::with('user', 'pendapatan')->get();

        return response()->json([
            'success' => true,
            'data' => $usaha
        ], 200);
    }

    // Get detail usaha by ID
    public function show($id)
    {
        $usaha = Usaha::with('pendapatan')->find($id);

        if (!$usaha) {
            return response()->json([
                'success' => false,
                'message' => 'Data usaha tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $usaha
        ], 200);
    }
}