<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // READ: Menampilkan semua kategori
    public function index()
    {
        $categories = Category::all();

        return view('categories.index', compact('categories'));
    }

    // CREATE: Form tambah kategori
    public function create()
    {
        return view('categories.create');
    }

    // STORE: Simpan kategori baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|max:255'
        ]);

        Category::create($validated);

        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }
}