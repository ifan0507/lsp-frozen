<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Detail_Stok_Opname;
use App\Models\Stok_Opname;
use App\Models\Stok_Opname_Keranjang;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StokOpnameController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Stok_Opname::with('user');

        if ($request->has('start_date') && $request->has('end_date')) {
            $query->whereBetween('tanggal', [$request->start_date, $request->end_date]);
        }

        $stokOpnames = $query->orderBy('tanggal', 'desc')->get();
        $breadcrumb = (object)[
            'title' => 'Stok Opname',
            'list' => ['Home', 'Stok Opname']
        ];

        $activeMenu = 'stok-opname';
        return view('stok-opname.index', ['breadcrumb' => $breadcrumb, 'activeMenu' => $activeMenu, 'stokOpnames' => $stokOpnames]);
    }

    public function searchBarang(Request $request)
    {
        $keyword = $request->get('q');

        if ($keyword) {
            $barangs = Barang::where('name', 'LIKE', '%' . $keyword . '%')
                ->select('id', 'name', 'stock')
                ->take(10)
                ->get();

            return response()->json($barangs);
        }

        return response()->json([]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $breadcrumb = (object)[
            'title' => 'Stok Opname',
            'list' => ['Stok Opname', 'Create']
        ];

        $keranjangs = Stok_Opname_Keranjang::where('user_id', Auth::id() ?? 1)->with('barang')->get();
        $activeMenu = 'stok-opname';
        return view('stok-opname.create', ['breadcrumb' => $breadcrumb, 'activeMenu' => $activeMenu, 'keranjangs' => $keranjangs]);
    }

    public function storeKeranjang(Request $request)
    {
        $request->validate([
            'barang_id'   => 'required|array',
            'barang_id.*' => 'required|exists:barangs,id',
            'stok_fisik'  => 'nullable|array',
            'selisih'     => 'nullable|array',
            'keterangan'  => 'nullable|array',
        ]);

        $userId = Auth::id() ?? 1;

        try {
            DB::beginTransaction();
            foreach ($request->barang_id as $key => $barangId) {

                $sistem = (int) Barang::find($barangId)->stock;
                $inputFisik = $request->stok_fisik[$key];
                $inputKoreksi = $request->selisih[$key];

                if ($inputKoreksi !== null && $inputKoreksi !== '') {
                    $koreksiFinal = (int) $inputKoreksi;
                    $fisikFinal   = $sistem + $koreksiFinal;
                } else {
                    $fisikFinal   = $inputFisik;

                    $koreksiFinal = $fisikFinal - $sistem;
                }

                Stok_Opname_Keranjang::updateOrCreate(
                    [
                        'user_id'   => $userId,
                        'barang_id' => $barangId,
                    ],
                    [
                        'stok_sistem' => $sistem,
                        'stok_fisik'  => $fisikFinal,
                        'selisih'     => $koreksiFinal,
                        'keterangan'  => $request->keterangan[$key] ?? null,
                    ]
                );
            }
            DB::commit();
            return redirect()->back()->with('success', 'Data berhasil masuk keranjang opname!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal menambahkan ke keranjang: ' . $e->getMessage());
        }
    }


    public function updateKeranjang(Request $request, $id)
    {
        $keranjang = Stok_Opname_Keranjang::findOrFail($id);
        $barangId = $keranjang->barang_id;

        $sistem = (int) Barang::find($barangId)->stock;
        $inputFisik = $request->stok_fisik;
        $inputKoreksi = $request->selisih;

        if ($inputKoreksi !== null && $inputKoreksi !== '') {
            $koreksiFinal = (int) $inputKoreksi;
            $fisikFinal   = $sistem + $koreksiFinal;
        } else {
            $fisikFinal   = (int) $inputFisik;
            $koreksiFinal = $fisikFinal - $sistem;
        }
        try {
            DB::beginTransaction();
            $keranjang->update([
                'stok_sistem' => $sistem,
                'stok_fisik'  => $fisikFinal,
                'selisih'     => $koreksiFinal,
                'keterangan'  => $request->keterangan,
            ]);
            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Data berhasil diupdate!',
                'data'    => [
                    'stok_sistem' => $sistem,
                    'stok_fisik'  => $fisikFinal,
                    'selisih'     => $koreksiFinal,
                ]
            ]);
        } catch (\Exception $th) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupdate data: ' . $th->getMessage(),
            ], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $userId = Auth::id() ?? 1;

        $keranjangs = Stok_Opname_Keranjang::where('user_id', $userId)->get();

        if ($keranjangs->isEmpty()) {
            return redirect()->back()->with('error', 'Keranjang opname masih kosong!');
        }

        try {
            DB::beginTransaction();

            $tanggalSekarang = Carbon::now();
            $prefix = 'OPN-' . $tanggalSekarang->format('Ymd') . '-';

            $lastOpname = Stok_Opname::where('kode_opname', 'LIKE', $prefix . '%')
                ->orderBy('kode_opname', 'desc')
                ->first();

            $urutan = $lastOpname ? ((int) substr($lastOpname->kode_opname, -3)) + 1 : 1;
            $kodeOpname = $prefix . str_pad($urutan, 3, '0', STR_PAD_LEFT);

            $stokOpname = Stok_Opname::create([
                'kode_opname' => $kodeOpname,
                'tanggal'     => $tanggalSekarang->format('Y-m-d'),
                'user_id'     => $userId,
                'catatan'     => $request->catatan ?? '-',
            ]);

            foreach ($keranjangs as $item) {

                Detail_Stok_Opname::create([
                    'stok_opname_id' => $stokOpname->id,
                    'barang_id'      => $item->barang_id,
                    'stok_sistem'    => $item->stok_sistem,
                    'stok_fisik'     => $item->stok_fisik,
                    'selisih'        => $item->selisih,
                    'keterangan'     => $item->keterangan,
                ]);

                $barang = Barang::find($item->barang_id);
                if ($barang) {
                    $barang->update([
                        'stock' => $item->stok_fisik
                    ]);
                }
            }

            Stok_Opname_Keranjang::where('user_id', $userId)->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Stok Opname berhasil disimpan!',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal memproses Opname: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $opname = Stok_Opname::with(['user', 'details.barang'])->findOrFail($id);

        return view('stok-opname.show', compact('opname'));
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroyKeranjang(string $id)
    {
        Stok_Opname_Keranjang::destroy($id);
        return redirect()->back()->with('success', 'Data berhasil dihapus dari keranjang opname!');
    }
}
