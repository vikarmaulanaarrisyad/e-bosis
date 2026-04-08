<?php

namespace App\Http\Controllers;

use App\Models\JenisBelanja;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class JenisBelanjaController extends Controller
{
    public function data()
    {
        $query = JenisBelanja::orderBy('id', 'asc');

        return datatables($query)
            ->addIndexColumn()
            ->addColumn('selectAll', function ($q) {
                return '
                    <div class="form-check form-check-inline">
                        <input type="checkbox" class="form-check-input row-checkbox" name="selected[]" value="' . $q->id . '" data-id="' . $q->id . '">
                    </div>
                ';
            })
            ->addColumn('aksi', function ($q) {
                return '
                    <button onclick="editForm(`' . route('jenis-belanja.show', $q->id) . '`)" class="btn btn-sm btn-warning"  title="Edit">
                        <i class="fa fa-pencil-alt"></i>
                    </button>
                    <button onclick="deleteData(`' . route('jenis-belanja.destroy', $q->id) . '`,`' . $q->nama_jenis_belanja . '`)" class="btn btn-sm" style="background-color:#d81b60; color:#fff;" title="Delete">
                        <i class="fa fa-trash"></i>
                    </button>
            ';
            })
            ->escapeColumns([])
            ->make(true);
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.jenisBelanja.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kode_jenis_belanja' => 'required',
            'nama_jenis_belanja' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Maaf, inputan yang Anda masukkan salah. Silakan periksa kembali dan coba lagi.',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            DB::beginTransaction();

            // Simpan data baru
            $query = JenisBelanja::create([
                'kode_jenis_belanja' => $request->kode_jenis_belanja,
                'nama_jenis_belanja' => $request->nama_jenis_belanja,
                'keterangan_jenis_belanja' => $request->keterangan_jenis_belanja,
            ]);

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Data berhasil disimpan.',
                'data' => $query
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'message' => 'Terjadi kesalahan saat menyimpan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $query = JenisBelanja::findOrfail($id);

        return response()->json(['data' => $query]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $query = JenisBelanja::findOrfail($id);

        $validator = Validator::make($request->all(), [
            'kode_jenis_belanja' => 'required',
            'nama_jenis_belanja' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Maaf, inputan yang Anda masukkan salah. Silakan periksa kembali dan coba lagi.',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            DB::beginTransaction();

            // Simpan data baru
            $query->update([
                'kode_jenis_belanja' => $request->kode_jenis_belanja,
                'nama_jenis_belanja' => $request->nama_jenis_belanja,
                'keterangan_jenis_belanja' => $request->keterangan_jenis_belanja,
            ]);

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Data berhasil diperbaharui.',
                'data' => $query
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'message' => 'Terjadi kesalahan saat menyimpan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $query = JenisBelanja::findOrfail($id);

        $query->delete();
        return response()->json(['message' => 'Data berhasil dihapus.']);
    }

    /**
     * Remove All resource from storage.
     */
    public function deleteSelected(Request $request)
    {
        $ids = $request->input('ids');

        if (!$ids || !is_array($ids)) {
            return response()->json(['message' => 'Tidak ada data yang dipilih.'], 422);
        }

        try {
            // Setelah semua file dihapus, hapus data dari database
            JenisBelanja::whereIn('id', $ids)->delete();

            return response()->json(['message' => count($ids) . ' Data berhasil dihapus.']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Gagal menghapus data: ' . $e->getMessage()], 500);
        }
    }

    public function tersedia(Request $request)
    {
        $search = $request->get('search');

        $query = JenisBelanja::select('id', 'nama_jenis_belanja');

        // filter jika ada keyword
        if ($search) {
            $query->where('nama_jenis_belanja', 'like', '%' . $search . '%');
        }

        // batasi biar tidak berat
        $data = $query->limit(20)->get();

        return response()->json([
            'results' => $data->map(function ($item) {
                return [
                    'id'   => $item->id,
                    'text' => $item->nama_jenis_belanja
                ];
            })
        ]);
    }
}
