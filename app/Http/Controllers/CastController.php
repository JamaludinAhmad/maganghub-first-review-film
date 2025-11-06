<?php

namespace App\Http\Controllers;

use App\Models\Cast;
use Illuminate\Http\Request;

class CastController extends Controller
{
    //
    public function index(){
        $casts = Cast::all();
        return view('casts.index', compact('casts'));
    }

    public function create(){
        return view('casts.create');
    }

    public function store(Request $request){
        $request->validate([
            'nama' => 'required',
            'umur' => 'required|integer|min:1',
            'bio'
        ]);

        Cast::create($request->all());
        return redirect()->route('cast.index');
    }

    public function show(string $id){
        $cast = Cast::findOrFail($id);
        return view ('casts.show', compact('cast'));
    }

    public function edit(string $id){
        $cast = Cast::findOrFail($id);
        return view ('casts.edit', compact('cast'));
    }

    public function update(Request $request, string $id) {
        $request->validate([
            'nama' => 'required|max:255',
            'umur' => 'required|integer|min:1',
            'bio' => 'required',
        ]);
        $cast = Cast::findOrFail($id);
        $cast->update($request->all());
        return redirect()->route('cast.index');
    }

    public function destroy(string $id) {
        $cast = Cast::findOrFail($id);
        $cast->delete();
        return redirect()->route('cast.index');
    }


}
