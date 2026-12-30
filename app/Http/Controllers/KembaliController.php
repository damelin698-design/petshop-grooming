<?php

namespace App\Http\Controllers;

use App\Models\Hewan;
use App\Models\Info;
use App\Models\Kembali;
use App\Models\Pemilik;
use Illuminate\Http\Request;

class KembaliController extends Controller
{
    public function index()
    {
        $kembali = kembali::all();

        return view('kembali.index', compact(['kembali']));
    }

    public function create(Request $request)
    {
        $pemilik = Pemilik::all();
        $hewan = Hewan::all();
        $info = Info::all();

        return view('kembali.create', compact('info', 'hewan', 'pemilik'));
    }

    public function store(Request $request)
    {
        $kembali = new Kembali();
        $kembali->id_nama_hewan = $request->input('id_nama_hewan');
        $kembali->nama_pemilik = $request->input('nama_pemilik');
        $kembali->jenis_grooming = $request->input('jenis_grooming');
        $kembali->tgl_pengambilan = $request->input('tgl_pengambilan');
        $kembali->status = $request->input('status');
        $kembali->save();

        return redirect('kembali');
    }

    public function edit(Request $request, $id)
    {
        $kembali = Kembali::findOrFail($id);

        return view('kembali.edit', compact(['kembali']));
    }

    public function update(Request $request, $id)
    {
        $kembali = Kembali::find($id);
        $kembali->update($request->except(['_token', '_method']));

        return redirect('/kembali');
    }

    public function destroy(Request $request, $id)
    {
        $kembali = Kembali::find($id);
        $kembali->delete();

        return redirect('/kembali');
    }
}
