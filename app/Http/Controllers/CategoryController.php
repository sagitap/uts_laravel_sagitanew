<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');
        $categories = Category::when($q, function($query) use ($q) {
            $query->where('name','like',"%{$q}%");
        })->orderBy('created_at','desc')->paginate(10)->withQueryString();

        return view('categories.index', compact('categories','q'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $request->validate(['name'=>'required|string|unique:categories,name']);
        Category::create($request->only('name'));
        return redirect()->route('categories.index')->with('success','Kategori berhasil ditambahkan');
    }

    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $request->validate(['name'=>'required|string|unique:categories,name,'.$category->id]);
        $category->update($request->only('name'));
        return redirect()->route('categories.index')->with('success','Kategori berhasil diupdate');
    }

    public function destroy(Category $category)
    {
        $category->delete();
        return redirect()->route('categories.index')->with('success','Kategori berhasil dihapus');
    }
}
