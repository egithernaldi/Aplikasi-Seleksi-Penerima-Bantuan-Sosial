<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use App\Models\SubKriteria;
use Illuminate\Http\Request;

class KriteriaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kriteria = Kriteria::all();
        

        return view('content.kriteria.index', compact('kriteria'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('content.kriteria.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $kriteria = new Kriteria();
        $kriteria->nama_kriteria = $request->input('nama_kriteria');
        $kriteria->jenis = $request->input('jenis');

        $kriteria->save();

        // Redirect back to the edit page with a success message
        return redirect()->route('kriteria-index')->with('success', 'Data Kriteria Berhasil Ditambah!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $kriteria = Kriteria::findOrFail($id);
        
        // Check if the kriteria has subcriteria
        $subkriteriaCount = SubKriteria::where('id_kriteria', $id)->count();
        
        // if ($subkriteriaCount > 0) {
        //     return redirect()->route('kriteria-index')->with('error', 'Kriteria tidak dapat dilihat karena sudah memiliki subkriteria!');
        // }
        
        $subkriteria = SubKriteria::where('id_kriteria', $id)->paginate(10);
        return view('content.kriteria.subkriteria.index', compact('kriteria', 'subkriteria'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $kriteria = Kriteria::findOrFail($id);
        
        // Check if the kriteria has subcriteria
        $subkriteriaCount = SubKriteria::where('id_kriteria', $id)->count();
        
        if ($subkriteriaCount > 0) {
            return redirect()->route('kriteria-index')->with('error', 'Kriteria tidak dapat diedit karena sudah memiliki subkriteria!');
        }
        
        return view('content.kriteria.edit', compact('kriteria'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $kriteria = Kriteria::findOrFail($id);
        
        // Check if the kriteria has subcriteria
        $subkriteriaCount = SubKriteria::where('id_kriteria', $id)->count();
        
        if ($subkriteriaCount > 0) {
            return redirect()->route('kriteria-index')->with('error', 'Kriteria tidak dapat diubah karena sudah memiliki subkriteria!');
        }
        
        $kriteria->nama_kriteria = $request->input('nama_kriteria');
        $kriteria->jenis = $request->input('jenis');

        $kriteria->save();

        // Redirect back to the edit page with a success message
        return redirect()->route('kriteria-index')->with('success', 'Data Kriteria Berhasil Diubah!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $kriteria = Kriteria::findOrFail($id);
        
        // Check if the kriteria has subcriteria
        $subkriteriaCount = SubKriteria::where('id_kriteria', $id)->count();
        
        if ($subkriteriaCount > 0) {
            return redirect()->route('kriteria-index')->with('error', 'Kriteria tidak dapat dihapus karena sudah memiliki subkriteria!');
        }
        
        $kriteria->delete();

        return redirect()->route('kriteria-index')->with('success', 'Data Kriteria Berhasil Dihapus!');
    }
}