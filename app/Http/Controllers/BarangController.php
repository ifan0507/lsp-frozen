<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\CategoryBarang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BarangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $breadcrumb = (object)[
            'title' => 'Barang',
            'list' => ['Home', 'Barang']
        ];

        $barangs = Barang::with('category')->get();
        $categories = CategoryBarang::where('delete_at', '0')->get();
        $activeMenu = 'barang';
        return view('barang.index', ['breadcrumb' => $breadcrumb, 'activeMenu' => $activeMenu, 'barangs' => $barangs, 'categories' => $categories]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $breadcrumb = (object)[
            'title' => 'Tambah Barang',
            'list' => ['Home', 'Barang', 'Tambah Barang']
        ];
        $categories = CategoryBarang::where('delete_at', '0')->get();

        $activeMenu = 'barang';
        return view('barang.create', ['breadcrumb' => $breadcrumb, 'activeMenu' => $activeMenu, 'categories' => $categories]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'kategori_id'      => 'required|exists:category_barangs,id',
            'name'             => 'required|string|max:255',
            'purchase_price'   => 'required|numeric|min:0',
            'selling_price'    => 'required|numeric|min:0',
            'satuan'           => 'required|string|max:50',
            'stock'            => 'required|integer|min:0',
            'min_stock'        => 'required|integer|min:0',
            'berat'            => 'nullable|numeric|min:0',
            'storage_location' => 'nullable|string|max:255',
            'description'      => 'nullable|string',
            'image'            => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ], [
            'kategori_id.required' => 'Kategori wajib dipilih.',
            'name.required'        => 'Nama barang wajib diisi.',
            'image.max'            => 'Ukuran gambar maksimal 2MB.',
            'image.mimes'          => 'Format gambar harus jpeg, png, jpg, atau webp.',
        ]);

        try {
            if ($request->hasFile('image')) {
                $imagePath = $request->file('image')->store('barang_images', 'public');
                $validatedData['image'] = $imagePath;
            }

            Barang::create($validatedData);
            return response()->json([
                'success' => true,
                'redirect' => route('barang'),
                'message' => 'Data barang berhasil ditambahkan!'
            ], 200);
        } catch (\Exception $e) {

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan pada server. Silakan coba lagi.'
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $breadcrumb = (object)[
            'title' => 'Detail Barang',
            'list' => ['Home', 'Barang', 'Detail Barang']
        ];
        $barang = Barang::with('category')->findOrFail($id);
        $activeMenu = 'barang';
        return view('barang.show', ['breadcrumb' => $breadcrumb, 'activeMenu' => $activeMenu, 'barang' => $barang]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $breadcrumb = (object)[
            'title' => 'Edit Barang',
            'list' => ['Home', 'Barang', 'Edit Barang']
        ];
        $barang = Barang::with('category')->findOrFail($id);
        $categories = CategoryBarang::where('delete_at', '0')->get();
        $activeMenu = 'barang';
        return view('barang.edit', ['breadcrumb' => $breadcrumb, 'activeMenu' => $activeMenu, 'barang' => $barang, 'categories' => $categories]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $barang = Barang::findOrFail($id);

        $validatedData = $request->validate([
            'kategori_id'      => 'required|exists:category_barangs,id',
            'name'             => 'required|string|max:255',
            'purchase_price'   => 'required|numeric|min:0',
            'selling_price'    => 'required|numeric|min:0',
            'satuan'           => 'required|string|max:50',
            'stock'            => 'required|integer|min:0',
            'min_stock'        => 'required|integer|min:0',
            'berat'            => 'nullable|numeric|min:0',
            'storage_location' => 'nullable|string|max:255',
            'description'      => 'nullable|string',
            'image'            => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ], [
            'kategori_id.required' => 'Kategori wajib dipilih.',
            'name.required'        => 'Nama barang wajib diisi.',
            'image.max'            => 'Ukuran gambar maksimal 2MB.',
            'image.mimes'          => 'Format gambar harus jpeg, png, jpg, atau webp.',
        ]);

        try {
            if ($request->hasFile('image')) {
                if ($barang->image && Storage::disk('public')->exists($barang->image)) {
                    Storage::disk('public')->delete($barang->image);
                }

                $imagePath = $request->file('image')->store('barang_images', 'public');
                $validatedData['image'] = $imagePath;
            }

            $barang->update($validatedData);

            return response()->json([
                'success' => true,
                'message' => 'Data barang berhasil diperbarui!'
            ], 200);
        } catch (\Exception $e) {

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan pada server saat memperbarui data.'
            ], 500);
        }
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Barang::where('id', $id)->update(['delete_at' => '1']);
        return response()->json([
            'success' => true,
            'message' => 'Data barang berhasil dinonaktifkan!'
        ], 200);
    }

    public function activate(string $id)
    {
        Barang::where('id', $id)->update(['delete_at' => '0']);
        return response()->json([
            'success' => true,
            'message' => 'Data barang berhasil diaktifkan!'
        ], 200);
    }
}
