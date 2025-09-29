<?php

namespace App\Http\Controllers;

use App\Models\Bantuan;
use Illuminate\Http\Request;

class BantuanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $bantuan = Bantuan::all();

        return view('content.bantuan.index', compact('bantuan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $bantuan = Bantuan::all();

        return view('content.bantuan.create', compact('bantuan'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $bantuan = new Bantuan();
        $bantuan->nama_bantuan = $request->input('nama_bantuan');
        $bantuan->besar_bantuan = $request->input('besar_bantuan');
        $bantuan->satuan = $request->input('satuan');
        $bantuan->keterangan = $request->input('keterangan');
        
        $bantuan->save();

        // Redirect back to the edit page with a success message (you can customize this)
        return redirect()->route('bantuan-index')->with('success', 'Data Bantuan Berhasil Ditambah!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $bantuan = Bantuan::findorfail($id);

        return view('content.bantuan.edit', compact('bantuan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $bantuan = Bantuan::findOrFail($id);
        $bantuan->nama_bantuan = $request->input('nama_bantuan');
        $bantuan->besar_bantuan = $request->input('besar_bantuan');
        $bantuan->satuan = $request->input('satuan');
        $bantuan->keterangan = $request->input('keterangan');
        
        $bantuan->save();

        // Redirect back to the edit page with a success message (you can customize this)
        return redirect()->route('bantuan-index')->with('success', 'Data Bantuan Berhasil Diubah!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $bantuan = Bantuan::findOrFail($id);
        $bantuan->delete();

        return back()->with('success', 'Data Bantuan Berhasil Dihapus!');
    }
}
