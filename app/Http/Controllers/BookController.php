<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Category;
use App\Models\Publisher;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');
        $books = Book::with(['category','publisher'])
            ->when($q, function($query) use ($q) {
                $query->where('title', 'like', "%{$q}%")
                      ->orWhere('isbn', 'like', "%{$q}%")
                      ->orWhereHas('category', function($q2) use ($q) {
                          $q2->where('name','like',"%{$q}%");
                      })
                      ->orWhereHas('publisher', function($q3) use ($q) {
                          $q3->where('name','like',"%{$q}%");
                      });
            })
            ->orderBy('created_at','desc')
            ->paginate(8)
            ->withQueryString();

        return view('books.index', compact('books','q'));
    }

    public function create()
    {
        $categories = Category::all();
        $publishers = Publisher::all();
        return view('books.create', compact('categories','publishers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'=>'required|string|max:255',
            'isbn'=>'required|unique:books,isbn',
            'category_id'=>'required|exists:categories,id',
            'publisher_id'=>'required|exists:publishers,id',
            'year'=>'nullable|integer',
            'stock'=>'required|integer|min:0',
        ]);

        Book::create($request->only(['title','isbn','category_id','publisher_id','year','stock']));
        return redirect()->route('books.index')->with('success','Buku berhasil ditambahkan');
    }

    public function edit(Book $book)
    {
        $categories = Category::all();
        $publishers = Publisher::all();
        return view('books.edit', compact('book','categories','publishers'));
    }

    public function update(Request $request, Book $book)
    {
        $request->validate([
            'title'=>'required|string|max:255',
            'isbn'=>'required|unique:books,isbn,'.$book->id,
            'category_id'=>'required|exists:categories,id',
            'publisher_id'=>'required|exists:publishers,id',
            'year'=>'nullable|integer',
            'stock'=>'required|integer|min:0',
        ]);

        $book->update($request->only(['title','isbn','category_id','publisher_id','year','stock']));
        return redirect()->route('books.index')->with('success','Buku berhasil diupdate');
    }

    public function destroy(Book $book)
    {
        $book->delete();
        return redirect()->route('books.index')->with('success','Buku berhasil dihapus');
    }
}
