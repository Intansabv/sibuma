<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pendapatan;
use App\Models\Usaha;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class PendapatanController extends Controller
{
    // Get semua pendapatan usaha milik user yang login
    public function index(Request $request)
    {
        $usaha = Usaha::where('user_id', $request->user()->id)->first();

        if (!$usaha) {
            return response()->json([
                'success' => false,
                'message' => 'Anda belum memiliki data usaha'
            ], 404);
        }

        $pendapatan = Pendapatan::where('usaha_id', $usaha->id)
                                ->orderBy('tahun', 'desc')
                                ->orderBy('bulan', 'desc')
                                ->get();

        return response()->json([
            'success' => true,
            'data' => $pendapatan
        ], 200);
    }

    // Tambah pendapatan baru
    public function store(Request $request)
    {
        $usaha = Usaha::where('user_id', $request->user()->id)->first();

        if (!$usaha) {
            return response()->json([
                'success' => false,
                'message' => 'Anda belum memiliki data usaha. Silakan daftarkan usaha terlebih dahulu.'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'bulan' => 'required|integer|min:1|max:12',
            'tahun' => 'required|integer|min:2020|max:2100',
            'jumlah_pendapatan' => 'required|numeric|min:0',
            'catatan' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        // Cek apakah sudah ada data untuk bulan dan tahun yang sama
        $existing = Pendapatan::where('usaha_id', $usaha->id)
                              ->where('bulan', $request->bulan)
                              ->where('tahun', $request->tahun)
                              ->first();

        if ($existing) {
            return response()->json([
                'success' => false,
                'message' => 'Data pendapatan untuk bulan dan tahun ini sudah ada'
            ], 400);
        }

        $pendapatan = Pendapatan::create([
            'usaha_id' => $usaha->id,
            'bulan' => $request->bulan,
            'tahun' => $request->tahun,
            'jumlah_pendapatan' => $request->jumlah_pendapatan,
            'catatan' => $request->catatan
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data pendapatan berhasil ditambahkan',
            'data' => $pendapatan
        ], 201);
    }

    // Get detail pendapatan by ID
    public function show(Request $request, $id)
    {
        $usaha = Usaha::where('user_id', $request->user()->id)->first();

        if (!$usaha) {
            return response()->json([
                'success' => false,
                'message' => 'Anda belum memiliki data usaha'
            ], 404);
        }

        $pendapatan = Pendapatan::where('id', $id)
                                ->where('usaha_id', $usaha->id)
                                ->first();

        if (!$pendapatan) {
            return response()->json([
                'success' => false,
                'message' => 'Data pendapatan tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $pendapatan
        ], 200);
    }

    // Update pendapatan
    public function update(Request $request, $id)
    {
        $usaha = Usaha::where('user_id', $request->user()->id)->first();

        if (!$usaha) {
            return response()->json([
                'success' => false,
                'message' => 'Anda belum memiliki data usaha'
            ], 404);
        }

        $pendapatan = Pendapatan::where('id', $id)
                                ->where('usaha_id', $usaha->id)
                                ->first();

        if (!$pendapatan) {
            return response()->json([
                'success' => false,
                'message' => 'Data pendapatan tidak ditemukan'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'bulan' => 'required|integer|min:1|max:12',
            'tahun' => 'required|integer|min:2020|max:2100',
            'jumlah_pendapatan' => 'required|numeric|min:0',
            'catatan' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $pendapatan->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Data pendapatan berhasil diupdate',
            'data' => $pendapatan
        ], 200);
    }

    // Delete pendapatan
    public function destroy(Request $request, $id)
    {
        $usaha = Usaha::where('user_id', $request->user()->id)->first();

        if (!$usaha) {
            return response()->json([
                'success' => false,
                'message' => 'Anda belum memiliki data usaha'
            ], 404);
        }

        $pendapatan = Pendapatan::where('id', $id)
                                ->where('usaha_id', $usaha->id)
                                ->first();

        if (!$pendapatan) {
            return response()->json([
                'success' => false,
                'message' => 'Data pendapatan tidak ditemukan'
            ], 404);
        }

        $pendapatan->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data pendapatan berhasil dihapus'
        ], 200);
    }

    // Get semua pendapatan (untuk admin)
    public function getAllPendapatan()
    {
        $pendapatan = Pendapatan::with('usaha.user')
                                ->orderBy('tahun', 'desc')
                                ->orderBy('bulan', 'desc')
                                ->get();

        return response()->json([
            'success' => true,
            'data' => $pendapatan
        ], 200);
    }

    // Dashboard admin - statistik pendapatan
    public function dashboard(Request $request)
    {
        // Total semua usaha
        $totalUsaha = Usaha::count();

        // Total pendapatan bulan ini
        $bulanIni = date('n');
        $tahunIni = date('Y');
        
        $pendapatanBulanIni = Pendapatan::where('bulan', $bulanIni)
                                        ->where('tahun', $tahunIni)
                                        ->sum('jumlah_pendapatan');

        // Pendapatan per bulan (12 bulan terakhir)
        $pendapatanPerBulan = Pendapatan::select(
            DB::raw('YEAR(created_at) as tahun'),
            DB::raw('MONTH(created_at) as bulan'),
            DB::raw('SUM(jumlah_pendapatan) as total')
        )
        ->where('created_at', '>=', now()->subMonths(12))
        ->groupBy('tahun', 'bulan')
        ->orderBy('tahun', 'desc')
        ->orderBy('bulan', 'desc')
        ->get();

        // Top 5 usaha dengan pendapatan tertinggi bulan ini
        $topUsaha = Pendapatan::select('usaha_id', DB::raw('SUM(jumlah_pendapatan) as total_pendapatan'))
                              ->where('bulan', $bulanIni)
                              ->where('tahun', $tahunIni)
                              ->groupBy('usaha_id')
                              ->orderBy('total_pendapatan', 'desc')
                              ->limit(5)
                              ->with('usaha')
                              ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'total_usaha' => $totalUsaha,
                'pendapatan_bulan_ini' => $pendapatanBulanIni,
                'pendapatan_per_bulan' => $pendapatanPerBulan,
                'top_usaha' => $topUsaha
            ]
        ], 200);
    }
}