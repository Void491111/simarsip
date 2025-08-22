<?php

namespace App\Http\Controllers;

use App\Models\Archive;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ArchiveController extends Controller
{
    /**
     * Menampilkan halaman daftar arsip.
     */
    public function index()
    {
        $archives = Archive::with(['user', 'category'])->latest()->get();
        return view('archives.index', compact('archives'));
    }

    /**
     * Menampilkan halaman form untuk unggah arsip baru.
     */
    public function create()
    {
        $categories = Category::all();
        return view('archives.create', compact('categories'));
    }

    /**
     * Menyimpan data arsip baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'document' => 'required|file|mimes:pdf,doc,docx,xls,xlsx,jpg,png|max:10240', // Maks 10MB
            'description' => 'nullable|string',
        ]);

        // Simpan file dan dapatkan path-nya
        $filePath = $request->file('document')->store('archives', 'public');

        // Buat record baru di database
        Archive::create([
            'user_id' => Auth::id(),
            'category_id' => $request->category_id,
            'title' => $request->title,
            'file_path' => $filePath,
            'description' => $request->description,
        ]);

        return redirect()->route('archives.index')->with('success', 'Arsip berhasil diunggah.');
    }
}
