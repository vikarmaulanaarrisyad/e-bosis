<?php

namespace App\Http\Controllers;

use App\Models\Pendapatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class PendapatanController extends Controller
{
    public function data()
    {
        $query = Pendapatan::orderBy('id', 'desc');

        return datatables($query)
            ->addIndexColumn()
            ->addColumn('selectAll', function ($q) {
                return '
                    <div class="form-check form-check-inline">
                        <input type="checkbox" class="form-check-input row-checkbox" name="selected[]" value="' . $q->id . '" data-id="' . $q->id . '">
                    </div>
                ';
            })
            ->editColumn('nominal', function ($q) {
                return format_uang($q->nominal);
            })
            ->editColumn('status', function ($q) {
                // Tentukan ikon dan teks berdasarkan status
                if ($q->status) {
                    $icon = 'fa-toggle-on text-success';
                    $text = 'Aktif';
                } else {
                    $icon = 'fa-toggle-off text-danger';
                    $text = 'Non Aktif';
                }

                // Kembalikan tombol dengan ikon + teks
                return '
                    <button onclick="updateStatus(' . $q->id . ')" class="btn btn-link p-0 d-flex align-items-center">
                        <i class="fas ' . $icon . ' fa-lg mr-1"></i>
                    </button>
                ';
            })
            ->addColumn('aksi', function ($q) {
                return '
                    <button onclick="editForm(`' . route('pendapatan.show', $q->id) . '`)" class="btn btn-sm btn-warning"  title="Edit">
                        <i class="fa fa-pencil-alt"></i>
                    </button>
                    <button onclick="deleteData(`' . route('pendapatan.destroy', $q->id) . '`,`' . $q->nama_pendapatan . '`)" class="btn btn-sm" style="background-color:#d81b60; color:#fff;" title="Delete">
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
        return view('admin.pendapatan.index');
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
            'nama_pendapatan' => 'required',
            'nominal' => 'required|regex:/^[0-9.]+$/',
            'keterangan' => 'nullable',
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
            $query = Pendapatan::create([
                'nama_pendapatan' => $request->nama_pendapatan,
                'nominal' =>  str_replace('.', '', $request->nominal),
                'keterangan' => $request->keterangan ?? '-',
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
        $query = Pendapatan::findOrfail($id);
        $query->nominal = format_uang($query->nominal);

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
        $query = Pendapatan::findOrfail($id);

        $validator = Validator::make($request->all(), [
            'nama_pendapatan' => 'required',
            'nominal' => 'required|regex:/^[0-9.]+$/',
            'keterangan' => 'nullable',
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
                'nama_pendapatan' => $request->nama_pendapatan,
                'nominal' =>  str_replace('.', '', $request->nominal),
                'keterangan' => $request->keterangan ?? '-',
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
        $query = Pendapatan::findOrfail($id);

        $query->delete();
        return response()->json(['message' => 'Data berhasil dihapus.']);
    }

    public function deleteSelected(Request $request)
    {
        $ids = $request->input('ids');

        if (!$ids || !is_array($ids)) {
            return response()->json(['message' => 'Tidak ada data yang dipilih.'], 422);
        }

        try {
            // Setelah semua file dihapus, hapus data dari database
            Pendapatan::whereIn('id', $ids)->delete();

            return response()->json(['message' => count($ids) . ' Data berhasil dihapus.']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Gagal menghapus data: ' . $e->getMessage()], 500);
        }
    }

    public function updateStatus($id)
    {
        try {
            // Set semua status aktif sebelumnya menjadi 0
            Pendapatan::where('status', '1')->update(['status' => '0']);

            // Aktifkan data yang dipilih
            $pendapatan = Pendapatan::findOrFail($id);
            $pendapatan->status = '1';
            $pendapatan->save();

            return response()->json([
                'status'  => true,
                'message' => 'Status berhasil diperbarui.',
                'nama'    => $pendapatan->nama_pendapatan,
                'status_value' => $pendapatan->status
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'status' => false,
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
