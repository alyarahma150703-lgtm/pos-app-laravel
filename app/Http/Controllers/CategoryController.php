<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Menampilkan semua data kategori dalam bentuk Card/Grid (10 menu atau lebih)
     */
    public function index()
    {
        // Mengambil semua data dari tabel categories di database
        $categories = Category::all();

        // Mengirim data ke file resources/views/categories/index.blade.php
        return view('categories.index', compact('categories'));
    }

    /**
     * Menampilkan halaman form untuk menambah kategori baru
     */
    public function create()
    {
        return view('categories.create');
    }

    /**
     * Menyimpan data kategori baru ke dalam database
     */
    public function store(Request $request)
    {
        // Validasi input data wajib diisi
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'nullable|string'
        ]);

        // Proses simpan ke database
        Category::create([
            'name' => $request->name,
            'description' => $request->description,
            'status' => $request->status ?? 'Active', // Default jika kosong otomatis Active
        ]);

        // Jika sukses, kembali ke halaman utama kategori
        return redirect('/categories')->with('success', 'Category berhasil ditambahkan!');
    }

    /**
     * Menampilkan halaman form edit untuk kategori tertentu
     */
    public function edit($id)
    {
        // Cari data kategori berdasarkan ID, kalau tidak ketemu otomatis error 404
        $category = Category::findOrFail($id);

        return view('categories.edit', compact('category'));
    }

    /**
     * Memperbarui data kategori yang di-edit ke database
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'nullable|string'
        ]);

        $category = Category::findOrFail($id);
        $category->update([
            'name' => $request->name,
            'description' => $request->description,
            'status' => $request->status,
        ]);

        return redirect('/categories')->with('success', 'Category berhasil diperbarui!');
    }

    /**
     * Menghapus data kategori dari database
     */
    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return redirect('/categories')->with('success', 'Category berhasil dihapus!');
    }
}