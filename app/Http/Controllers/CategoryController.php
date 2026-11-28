<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CategoryProduct;

class CategoryController extends Controller
{
    public function index()
    {
        $kategori = CategoryProduct::paginate(10);

        return view('pages.category.show', [
            'kategori' => $kategori
        ]);
    }

    public function create()
    {
        return view('pages.category.addCategory');
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_name' => 'required|string|max:255',
            'description' => 'nullable|string'
        ]);

        CategoryProduct::create([
            'category_name' => $request->category_name,
            'description' => $request->description
        ]);

        return redirect('/category')->with('message', 'Data Kategori Berhasil Ditambahkan');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $kategori = CategoryProduct::findOrFail($id);

        return view('pages.category.edit', [
            'kategori' => $kategori
        ]);
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'category_name' => 'required|string|max:255',
            'description' => 'nullable|string'
        ]);

        $kategori = CategoryProduct::findOrFail($id);

        $kategori->update([
            'category_name' => $request->category_name,
            'description' => $request->description
        ]);

        return redirect('/category')->with('message', 'Data Kategori Berhasil Diperbarui');
    }

    public function destroy(string $id)
    {
        CategoryProduct::findOrFail($id)->delete();

        return redirect('/category')->with('message', 'Data Kategori Berhasil Dihapus');
    }
}
