<?php

namespace App\Http\Controllers;

use App\Models\BelanjaDetail;
use App\Models\BelanjaDetailBulan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class BelanjaDetailController extends Controller
{
    public function data()
    {
        $query = BelanjaDetail::with(['bulans', 'jenisBelanja', 'belanja', 'pendapatan']);

        return datatables($query)
            ->addIndexColumn()
            ->editColumn('komponen', function ($q) {
                return $q->jenisBelanja->nama_jenis_belanja;
            })
            ->addColumn('koefisien_1_target', function ($q) {
                return $q->koef_1_target ?? '-';
            })
            ->addColumn('koefisien_1_satuan', function ($q) {
                return $q->koef_1_satuan ?? '-';
            })

            ->addColumn('koefisien_2_target', function ($q) {
                return $q->koef_2_target ?? '-';
            })
            ->addColumn('koefisien_2_satuan', function ($q) {
                return $q->koef_2_satuan ?? '-';
            })
            ->addColumn('sumber_dana', function ($q) {
                return $q->pendapatan->nama_pendapatan ?? '-';
            })
            ->addColumn('harga_satuan', function ($q) {
                return format_uang($q->harga_satuan);
            })
            ->addColumn('subtotal', function ($q) {
                return format_uang($q->subtotal);
            })
            ->addColumn('akb', function ($q) {

                $bulanList = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agt', 'Sep', 'Okt', 'Nov', 'Des'];

                // keyBy bulan supaya bisa diakses dengan $bulanNumber
                $bulans = $q->bulans->keyBy('bulan');

                $html = '<div style="display:grid; grid-template-columns:repeat(3,1fr); gap:4px; text-align:center; padding-top:4px;">';

                foreach ($bulanList as $i => $namaBulan) {
                    $bulanNumber = $i + 1; // Januari = 1
                    $nilai = $bulans[$bulanNumber]->target ?? 0;
                    $html .= "<div>{$namaBulan}: {$nilai}</div>";
                }

                $html .= '</div>';

                return $html;
            })

            ->addColumn('aksi', function ($q) {
                return '
                    <button onclick="editForm(`' . route('belanja-detail.show', $q->id) . '`)" class="btn btn-sm btn-warning"  title="Edit">
                        <i class="fa fa-pencil-alt"></i>
                    </button>
                    <button onclick="deleteData(`' . route('belanja-detail.destroy', $q->id) . '`,`' . $q->jenisBelanja->nama_jenis_belanja . '`)" class="btn btn-sm" style="background-color:#d81b60; color:#fff;" title="Delete">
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
        //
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
            'belanja_id'        => 'required',
            'jenis_belanja_id'  => 'required',
            'harga_satuan'      => 'required',
            'koef_1_target'     => 'required|numeric|min:0',
            'koef_2_target'     => 'required|numeric|min:0',

            'bulans'            => 'required|array|min:1',
            'bulans.*.bulan'    => 'required|integer|between:1,12',
            'bulans.*.target'   => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            DB::beginTransaction();

            // =========================
            // AMBIL BULAN DARI INPUT
            // =========================
            $bulans = collect($request->bulans);

            // Hanya target > 0
            $bulansPositive = $bulans->filter(fn($item) => $item['target'] > 0);

            // =========================
            // FORMAT UANG
            // =========================
            $hargaSatuan = str_replace('.', '', $request->harga_satuan);

            // =========================
            // HITUNG TOTAL BULANAN HANYA TARGET > 0
            // =========================
            $k1 = $request->koef_1_target;
            $k2 = $request->koef_2_target;

            // Hitung totalKoef sesuai aturan: k2 > 1 -> k1 * k2, k2 <= 1 -> k1
            $totalKoef = ($k2 > 1) ? $k1 * $k2 : $k1;

            // Total bulanan dari input
            $totalBulanan = collect($request->bulans)->sum('target');

            if ($totalKoef != $totalBulanan) {
                return response()->json([
                    'status' => false,
                    'message' => "Total bulanan ($totalBulanan) harus sama dengan total koef ($totalKoef)"
                ], 422);
            }

            $subtotal = $totalBulanan * $hargaSatuan;

            // =========================
            // SIMPAN PARENT
            // =========================
            $detail = BelanjaDetail::create([
                'belanja_id'       => $request->belanja_id,
                'pendapatan_id'    => $request->pendapatan_id,
                'jenis_belanja_id' => $request->jenis_belanja_id,
                'harga_satuan'     => $hargaSatuan,
                'koef_1_target'    => $request->koef_1_target,
                'koef_2_target'    => $request->koef_2_target,
                'koef_1_satuan'    => $request->koef_1_satuan,
                'koef_2_satuan'    => $request->koef_2_satuan,
                'subtotal'         => $subtotal,
            ]);

            // =========================
            // SIMPAN BULAN (UPSERT HANYA TARGET > 0)
            // =========================
            foreach ($bulansPositive as $item) {
                BelanjaDetailBulan::updateOrCreate(
                    [
                        'belanja_detail_id' => $detail->id,
                        'bulan'             => $item['bulan'], // ambil dari input hidden
                    ],
                    [
                        'jenis_belanja_id'  => $request->jenis_belanja_id,
                        'target'            => $item['target'],
                    ]
                );
            }

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Data berhasil disimpan',
                'data' => $detail->load('bulans')
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function show($id)
    {
        $data = BelanjaDetail::with(['bulans', 'jenisBelanja', 'pendapatan'])->find($id);

        if (!$data) {
            return response()->json([
                'status' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        // Format uang
        $data->harga_satuan = format_uang($data->harga_satuan);
        $data->subtotal = format_uang($data->subtotal);

        return response()->json([
            'status' => true,
            'data' => $data
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, BelanjaDetail $belanjaDetail)
    {
        $validator = Validator::make($request->all(), [
            'belanja_id'       => 'required',
            'jenis_belanja_id' => 'required',
            'harga_satuan'     => 'required',
            'koef_1_target'    => 'required|numeric|min:0',
            'koef_2_target'    => 'required|numeric|min:0',
            'bulans'           => 'required|array|min:1',
            'bulans.*.bulan'   => 'required|integer|between:1,12',
            'bulans.*.target'  => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            DB::beginTransaction();

            $bulans = collect($request->bulans)->filter(fn($item) => $item['target'] > 0);

            $hargaSatuan = str_replace('.', '', $request->harga_satuan);
            $k1 = $request->koef_1_target;
            $k2 = $request->koef_2_target;

            // Hitung totalKoef sesuai aturan: k2 > 1 -> k1 * k2, k2 <= 1 -> k1
            $totalKoef = ($k2 > 1) ? $k1 * $k2 : $k1;

            // Total bulanan dari input
            $totalBulanan = collect($request->bulans)->sum('target');

            if ($totalKoef != $totalBulanan) {
                return response()->json([
                    'status' => false,
                    'message' => "Total bulanan ($totalBulanan) harus sama dengan total koef ($totalKoef)"
                ], 422);
            }

            $subtotal = $totalBulanan * $hargaSatuan;

            $belanjaDetail->update([
                'belanja_id'       => $request->belanja_id,
                'pendapatan_id'    => $request->pendapatan_id,
                'jenis_belanja_id' => $request->jenis_belanja_id,
                'harga_satuan'     => $hargaSatuan,
                'koef_1_target'    => $request->koef_1_target,
                'koef_2_target'    => $request->koef_2_target,
                'koef_1_satuan'    => $request->koef_1_satuan,
                'koef_2_satuan'    => $request->koef_2_satuan,
                'subtotal'         => $subtotal,
            ]);

            foreach ($bulans as $item) {
                BelanjaDetailBulan::updateOrCreate(
                    [
                        'belanja_detail_id' => $belanjaDetail->id,
                        'bulan'             => $item['bulan'],
                    ],
                    [
                        'jenis_belanja_id' => $request->jenis_belanja_id,
                        'target'           => $item['target'],
                    ]
                );
            }

            // Hapus bulan yang tidak ada
            $bulanInput = $bulans->pluck('bulan')->toArray();
            BelanjaDetailBulan::where('belanja_detail_id', $belanjaDetail->id)
                ->whereNotIn('bulan', $bulanInput)
                ->delete();

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Data berhasil diupdate',
                'data' => $belanjaDetail->load('bulans')
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(BelanjaDetail $belanjaDetail)
    {
        try {
            DB::beginTransaction();

            // hapus detail bulanan dulu
            BelanjaDetailBulan::where('belanja_detail_id', $belanjaDetail->id)->delete();

            // hapus parent
            $belanjaDetail->delete();

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Data berhasil dihapus'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
