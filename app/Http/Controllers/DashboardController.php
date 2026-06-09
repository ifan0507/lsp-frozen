<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\CategoryBarang;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $breadcrumb = (object)[
            'title' => 'Dashboard',
            'list' => ['Home', 'Welcome']
        ];
        $totalBarang = Barang::count();
        $totalKategori = CategoryBarang::count();
        $stokMenipis = Barang::where('stock', '<', 20)
            ->where('stock', '>', 0)
            ->count();
        $stokHabis = Barang::where('stock', '<=', 0)->count();
        $barangs = Barang::with('category')->get();
        $categories = CategoryBarang::where('delete_at', '0')->get();
        $activeMenu = 'dashboard';
        return view('dashboard', ['breadcrumb' => $breadcrumb, 'activeMenu' => $activeMenu, 'totalBarang' => $totalBarang, 'totalKategori' => $totalKategori, 'stokMenipis' => $stokMenipis, 'stokHabis' => $stokHabis, 'barangs' => $barangs, 'categories' => $categories]);
    }

    public function bantuan() {}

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
        //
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
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
