<?php

namespace App\Http\Controllers;

use App\Models\Info;
use Illuminate\Http\Request;

class InfoController extends Controller
{
    public function info()
    {
        $info = Info::all();
        return view('info.jenis', compact(['info']));
    }

    public function create(Request $request)
    {
        return view('info.create');
    }

    public function store(Request $request)
    {
        Info::create($request->except(['_token','submit']));
        return redirect('/info');
    }

    public function edit(Request $request, $id)
    {
        $info = Info::findOrFail($id);
        return view('info.edit', compact(['info']));
    }

    public function update(Request $request, $id)
    {
        $info = Info::find($id);
        $info->update($request->except(['_token', '_method']));
        return redirect('/info');
    }

    public function destroy(Request $request, $id)
    {
        $info = Info::find($id);
        $info->delete();
        return redirect('/info');
    }
}
