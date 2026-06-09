<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\CategoryBarang;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $breadcrumb = (object)[
            'title' => 'Kategori Barang',
            'list' => ['Home', 'Kategori Barang']
        ];

        $categories = CategoryBarang::withCount('barang')->get();

        $activeMenu = 'category';
        return view('category-barang.index', ['breadcrumb' => $breadcrumb, 'activeMenu' => $activeMenu, 'categories' => $categories]);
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
        $request->validate([
            'nama_kategori' => 'required|string|max:255|unique:category_barangs,name',
        ], [
            'nama_kategori.unique' => 'Nama kategori sudah ada.',
        ]);

        CategoryBarang::create([
            'name' => $request->nama_kategori,
        ]);

        return response()->json(['success' => true, 'message' => 'Kategori berhasil ditambahkan']);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        return CategoryBarang::findOrFail($id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $category = CategoryBarang::findOrFail($id);

        if ($category->name !== $request->e_nama_kategori) {
            $request->validate([
                'e_nama_kategori' => 'required|string|max:255|unique:category_barangs,name,' . $id,
            ], [
                'e_nama_kategori.unique' => 'Nama kategori sudah ada.',
            ]);
        }
        $category->update([
            'name' => $request->e_nama_kategori,
        ]);

        return response()->json(['success' => true, 'message' => 'Kategori berhasil diperbarui']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $barangWithCategory = Barang::where('kategori_id', $id)->get();
        $barangWithCategory->each(function ($barang) {
            $barang->update(['delete_at' => '1']);
        });
        CategoryBarang::where('id', $id)->update(['delete_at' => '1']);
        return response()->json(['success' => true, 'message' => 'Kategori berhasil dinonaktifkan']);
    }
    public function activate(string $id)
    {
        $barangWithCategory = Barang::where('kategori_id', $id)->get();
        $barangWithCategory->each(function ($barang) {
            $barang->update(['delete_at' => '0']);
        });
        CategoryBarang::where('id', $id)->update(['delete_at' => '0']);
        return response()->json(['success' => true, 'message' => 'Kategori berhasil diaktifkan']);
    }
}
