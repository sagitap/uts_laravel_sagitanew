<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Publisher;

class PublisherController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');
        $publishers = Publisher::when($q, function($query) use ($q) {
            $query->where('name','like',"%{$q}%");
        })->orderBy('created_at','desc')->paginate(10)->withQueryString();

        return view('publishers.index', compact('publishers','q'));
    }

    public function create()
    {
        return view('publishers.create');
    }

    public function store(Request $request)
    {
        $request->validate(['name'=>'required|string|unique:publishers,name','address'=>'nullable|string']);
        Publisher::create($request->only('name','address'));
        return redirect()->route('publishers.index')->with('success','Penerbit berhasil ditambahkan');
    }

    public function edit(Publisher $publisher)
    {
        return view('publishers.edit', compact('publisher'));
    }

    public function update(Request $request, Publisher $publisher)
    {
        $request->validate(['name'=>'required|string|unique:publishers,name,'.$publisher->id,'address'=>'nullable|string']);
        $publisher->update($request->only('name','address'));
        return redirect()->route('publishers.index')->with('success','Penerbit berhasil diupdate');
    }

    public function destroy(Publisher $publisher)
    {
        $publisher->delete();
        return redirect()->route('publishers.index')->with('success','Penerbit berhasil dihapus');
    }
}
