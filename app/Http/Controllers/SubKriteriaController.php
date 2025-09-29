<?php

namespace App\Http\Controllers;

use App\Models\SubKriteria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SubKriteriaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'id_kriteria' => 'required|exists:kriteria,id',
            'nama_sub' => 'required|string|max:255',
            'nilai' => 'required|numeric',
        ]);

        // Generate custom ID: sub-IDKRITERIA-NNNN
        $idKriteria = $request->input('id_kriteria');
        $customId = DB::transaction(function () use ($idKriteria) {
            // Hitung jumlah subkriteria untuk id_kriteria ini (dengan kunci)
            $counter = SubKriteria::lockForUpdate()
                ->where('id_kriteria', $idKriteria)
                ->count() + 1;

            // Validasi batas maksimum
            if ($counter > 9999) {
                throw new \Exception('Batas maksimum subkriteria untuk kriteria ini tercapai.');
            }

            // Format ID
            return sprintf('sub-%s-%04d', $idKriteria, $counter);
        });

        // Simpan data subkriteria
        $subkriteria = new SubKriteria();
        $subkriteria->id = $customId; // Set custom ID
        $subkriteria->id_kriteria = $idKriteria;
        $subkriteria->nama_sub = $request->input('nama_sub');
        $subkriteria->nilai = $request->input('nilai');

        $subkriteria->save();

        // Redirect back to the edit page with a success message
        return back()->with('success', 'Data SubKriteria Berhasil Ditambah!');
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
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $subkriteria = SubKriteria::findorfail();
        $subkriteria->nama_sub = $request->input('nama_sub');
        $subkriteria->nilai = $request->input('nilai');

        $subkriteria->save();

        // Redirect back to the edit page with a success message (you can customize this)
        return back()->with('success', 'Data SubKriteria Berhasil Diubah!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $subkriteria = SubKriteria::findOrFail($id);
        $subkriteria->delete();

        return back()->with('success', 'Data SubKriteria Berhasil Dihapus!');
    }
}
