<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Kurir;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class KurirController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
           try {
            $query = Kurir::query();

            // 1. Pencarian nama (?search=budi+agung -> match "Budiono Hadi Agung")
            if ($request->filled('search')) {
                $kataKunci = explode(' ', trim($request->search));

                foreach ($kataKunci as $kata) {
                    if ($kata !== '') {
                        $query->where('nama', 'like', '%' . $kata . '%');
                    }
                }
            }

            // 2. Filter level (?level=2,3)
            if ($request->filled('level')) {
                $levels = explode(',', $request->level);
                $query->whereIn('level', $levels);
            }

            // 3. Sorting (Default: nama A-Z, bisa override ke tanggal didaftarkan)
            $sortBy = $request->input('sort_by', 'nama');
            $order = strtolower($request->input('order', 'asc'));

            if (!in_array($order, ['asc', 'desc'])) {
                $order = 'asc';
            }

            if ($sortBy === 'tanggal_daftar' || $sortBy === 'created_at') {
                $query->orderBy('created_at', $order);
            } else {
                $query->orderBy('nama', $order);
            }

            // 4. Pagination
            $perPage = (int) $request->input('per_page', 10);
            $kurirs = $query->paginate($perPage);

            return response()->json([
                'status' => true,
                'message' => 'Data kurir berhasil diambil',
                'data' => $kurirs,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Terjadi kesalahan saat mengambil data kurir',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'nama' => 'required|string|max:255',
                'telepon' => 'required|string|max:20',
                'tipe_kendaraan' => 'required|in:Sepeda Motor,Mobil',
                'level' => 'required|integer|min:1|max:5',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Validasi input gagal',
                    'errors' => $validator->errors(),
                ], 422);
            }

            $kurir = Kurir::create($validator->validated());

            return response()->json([
                'status' => true,
                'message' => 'Data kurir berhasil ditambahkan',
                'data' => $kurir,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Terjadi kesalahan saat menyimpan data kurir',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
           try {
            $kurir = Kurir::find($id);

            if (!$kurir) {
                return response()->json([
                    'status' => false,
                    'message' => 'Data kurir tidak ditemukan',
                ], 404);
            }

            return response()->json([
                'status' => true,
                'message' => 'Detail data kurir berhasil diambil',
                'data' => $kurir,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Terjadi kesalahan saat mengambil detail kurir',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
          try {
            $kurir = Kurir::find($id);

            if (!$kurir) {
                return response()->json([
                    'status' => false,
                    'message' => 'Data kurir tidak ditemukan',
                ], 404);
            }

            $validator = Validator::make($request->all(), [
                'nama' => 'sometimes|required|string|max:255',
                'telepon' => 'sometimes|required|string|max:20',
                'tipe_kendaraan' => 'sometimes|required|in:Sepeda Motor,Mobil',
                'level' => 'sometimes|required|integer|min:1|max:5',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Validasi input gagal',
                    'errors' => $validator->errors(),
                ], 422);
            }

            $kurir->update($validator->validated());

            return response()->json([
                'status' => true,
                'message' => 'Data kurir berhasil diperbarui',
                'data' => $kurir,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Terjadi kesalahan saat memperbarui data kurir',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $kurir = Kurir::find($id);

            if (!$kurir) {
                return response()->json([
                    'status' => false,
                    'message' => 'Data kurir tidak ditemukan',
                ], 404);
            }

            $kurir->delete();

            return response()->json([
                'status' => true,
                'message' => 'Data kurir berhasil dihapus',
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Terjadi kesalahan saat menghapus data kurir',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
