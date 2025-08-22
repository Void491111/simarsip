<?php

namespace App\Http\Controllers;

use App\Models\Category; // <-- Jangan lupa tambahkan ini
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // 1. Ambil semua data dari tabel categories, urutkan dari yang terbaru
        $categories = Category::latest()->get();

        // 2. Kirim data tersebut ke file view
        return view('categories.index', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. Validasi input: nama wajib diisi dan tidak boleh sama
        $request->validate([
            'name' => 'required|string|max:255|unique:categories',
        ]);

        // 2. Simpan data baru ke dalam tabel categories
        Category::create([
            'name' => $request->name,
        ]);

        // 3. Kembali ke halaman index dengan pesan sukses
        return redirect()->route('categories.index')->with('success', 'Kategori baru berhasil ditambahkan.');
    }

    // ... fungsi-fungsi lain biarkan saja dulu ...
}