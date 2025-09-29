<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Korong;

class KorongController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $korong = Korong::all();

        return view('content.korong.index', compact('korong'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('content.korong.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $korong = new Korong();
        $korong->nama_korong = $request->input('nama_korong');
        $korong->keterangan = $request->input('keterangan');
        
        $korong->save();

        // Redirect back to the edit page with a success message (you can customize this)
        return redirect()->route('korong-index')->with('success', 'Data Korong Berhasil Ditambah!');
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
        $korong = Korong::findorfail($id);

        return view('content.korong.edit', compact('korong'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $korong = Korong::findOrFail($id);
        $korong->nama_bantuan = $request->input('nama_korong');
        $korong->besar_bantuan = $request->input('keterangan');
        
        
        $korong->save();

        // Redirect back to the edit page with a success message (you can customize this)
        return redirect()->route('korong-index')->with('success', 'Data Bantuan Berhasil Diubah!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $korong = Korong::findOrFail($id);
        $korong->delete();

        return back()->with('success', 'Data Korong Berhasil Dihapus!');
    }
}
