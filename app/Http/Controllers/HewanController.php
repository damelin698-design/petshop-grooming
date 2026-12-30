<?php

namespace App\Http\Controllers;

use App\Models\Hewan;
use App\Models\Pemilik;
use Illuminate\Http\Request;

class HewanController extends Controller
{
    public function index()
    {
        $hewan = Hewan::with('pemilik')->get();

        return view('hewan.index', compact('hewan'));
    }

    public function create()
    {
        $pemilik = Pemilik::all();

        return view('hewan.create', compact('pemilik'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'jenis_hewan' => 'required',
            'nama_hewan' => 'required',
            'pemilik' => 'required',
            'tanggal_grooming' => 'required|date',
        ]);

        Hewan::create([
            'jenis_hewan' => $request->jenis_hewan,
            'nama_hewan' => $request->nama_hewan,
            'pemilik_id' => $request->pemilik,
            'tanggal_grooming' => $request->tanggal_grooming,
        ]);

        return redirect('/hewan');
    }

    public function show(Request $request, $id)
    {
        $hewan = Hewan::findOrFail($id);

        return view('hewan.show', compact('hewan'));
    }

    public function edit($id)
    {
        $hewan = Hewan::find($id);
        $pemilik = Pemilik::all();

        return view('hewan.edit', compact('pemilik', 'hewan'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'jenis_hewan' => 'required',
            'nama_hewan' => 'required',
            'pemilik' => 'required',
            'tanggal_grooming' => 'required|date',
        ]);

        $hewan = Hewan::findOrFail($id);

        $hewan->update([
            'jenis_hewan' => $request->jenis_hewan,
            'nama_hewan' => $request->nama_hewan,
            'pemilik_id' => $request->pemilik,
            'tanggal_grooming' => $request->tanggal_grooming,
        ]);

        return redirect('/hewan');
    }

    public function destroy($id)
    {
        $hewan = Hewan::find($id);
        $hewan->delete();

        return redirect('/hewan');
    }
}
