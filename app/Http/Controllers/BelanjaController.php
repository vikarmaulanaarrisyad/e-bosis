<?php

namespace App\Http\Controllers;

use App\Models\Belanja;
use App\Models\Pendapatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class BelanjaController extends Controller
{
    public function data()
    {
        $query = Belanja::with(['pendapatan', 'kegiatan'])
            ->whereHas('pendapatan', function ($q) {
                $q->where('status', '1'); // hanya yang status = 1
            })
            ->orderBy('id', 'desc');

        return datatables($query)
            ->addIndexColumn()
            ->addColumn('selectAll', function ($q) {
                return '
                    <div class="form-check form-check-inline">
                        <input type="checkbox" class="form-check-input row-checkbox" name="selected[]" value="' . $q->id . '" data-id="' . $q->id . '">
                    </div>
                ';
            })
            ->editColumn('pendapatan', function ($q) {
                return $q->pendapatan->nama_pendapatan;
            })
            ->editColumn('kegiatan', function ($q) {
                return $q->kegiatan->nama_kegiatan;
            })
            ->editColumn('total_pengeluaran', function ($q) {
                return format_uang($q->total_pengeluaran);
            })
            ->addColumn('aksi', function ($q) {
                return '
                  <a href="' . route('belanja.detail', $q->id) . '" class="btn btn-sm btn-info" title="Detail">
                        <i class="fa fa-eye"></i>
                    </a>
                    <button onclick="editForm(`' . route('belanja.show', $q->id) . '`)" class="btn btn-sm btn-warning"  title="Edit">
                        <i class="fa fa-pencil-alt"></i>
                    </button>
                    <button onclick="deleteData(`' . route('belanja.destroy', $q->id) . '`,`' . $q->kegiatan->nama_kegiatan . '`)" class="btn btn-sm" style="background-color:#d81b60; color:#fff;" title="Delete">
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
        return view('admin.belanja.index');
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
            'kegiatan_id' => 'required',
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

            $pendapatan = Pendapatan::where('status', '1')->first();

            if (!$pendapatan) {
                return response()->json([
                    'status' => false,
                    'message' => 'Belum ada data Pendapatan aktif',
                    'errors' => []
                ], 422);
            }

            // Simpan data baru
            $query = Belanja::create([
                'kegiatan_id' => $request->kegiatan_id,
                'pendapatan_id' => $pendapatan->id,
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
        $belanja = Belanja::with(['kegiatan', 'pendapatan'])->findOrFail($id);

        return response()->json([
            'data' => [
                'id' => $belanja->id,
                'kegiatan' => [
                    'id' => $belanja->kegiatan->id,
                    'nama_kegiatan' => $belanja->kegiatan->nama_kegiatan
                ],
            ]
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function detail($id)
    {
        $belanja = Belanja::with(['kegiatan', 'pendapatan'])->findOrFail($id);
        return view('admin.belanja.detail', compact('belanja'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $query = Belanja::findOrfail($id);

        $validator = Validator::make($request->all(), [
            'kegiatan_id' => 'required',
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

            $pendapatan = Pendapatan::where('status', '1')->first();

            if (!$pendapatan) {
                return response()->json([
                    'status' => false,
                    'message' => 'Belum ada data Pendapatan aktif',
                    'errors' => []
                ], 422);
            }

            // Simpan data baru
            $query->update([
                'kegiatan_id' => $request->kegiatan_id,
                'pendapatan_id' => $pendapatan->id,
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
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $query = Belanja::findOrfail($id);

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
            Belanja::whereIn('id', $ids)->delete();

            return response()->json(['message' => count($ids) . ' Data berhasil dihapus.']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Gagal menghapus data: ' . $e->getMessage()], 500);
        }
    }
}
