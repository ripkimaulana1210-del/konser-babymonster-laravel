<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penonton;

class PenontonController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        if ($search) {
            $penonton = Penonton::where('nama', 'like', '%' . $search . '%')->get();
        } else {
            $penonton = Penonton::all();
        }

        return view('penonton.index', compact('penonton'));
    }

    public function create()
    {
        return view('penonton.create');
    }

    public function store(Request $request)
    {
        Penonton::create($request->all());

        return redirect('/penonton')->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $penonton = Penonton::find($id);
        return view('penonton.edit', compact('penonton'));
    }

    public function update(Request $request, $id)
    {
        $penonton = Penonton::find($id);
        $penonton->update($request->all());

        return redirect('/penonton')->with('success', 'Data berhasil diupdate');
    }

    public function delete($id)
    {
        Penonton::destroy($id);

        return redirect('/penonton')->with('success', 'Data berhasil dihapus');
    }
}
