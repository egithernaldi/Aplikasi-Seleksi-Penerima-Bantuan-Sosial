<?php

namespace App\Http\Controllers;

use App\Exports\WargaExport;
use App\Imports\WargaMultipleImport;
use App\Models\Korong;
use App\Models\Warga;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Facades\Excel;

class WargaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $korongId = $request->get('id_korong');  // Ambil dari query string

        // Jika user adalah Wali Korong, ambil hanya korong yang dia kelola
        if (auth()->user()->role == 'Wali Korong') {
            $korongs = Korong::where('id', auth()->user()->id_korong)->get();
            $warga = Warga::with('korong')
                ->where('id_korong', auth()->user()->id_korong)
                ->where('status', 'perwakilan');

            // Jika ada korongId yang dipilih, validasi apakah sesuai dengan korong user
            if ($korongId && $korongId != auth()->user()->id_korong) {
                abort(404);
            }
        } else {
            $korongs = Korong::all();  // Ambil semua korong untuk dropdown
            $warga = Warga::with('korong')->where('status', 'perwakilan');

            if ($korongId) {
                $warga = $warga->where('id_korong', $korongId);
            }
        }

        $warga = $warga->get();

        return view('content.warga.index', compact('warga', 'korongs', 'korongId'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $korong = Korong::all();
        return view('content.warga.create', compact('korong'));
    }

    public function keluarga(string $nik)
    {
        $warga = Warga::findOrFail($nik);
        return view('content.warga.keluarga', compact('warga'));
    }

    /**
     * Store a newly created resource in storage.
     */
     

    /**
     * Display the specified resource.
     */
    public function show(string $nik)
    {
        $warga = Warga::findOrFail($nik);

        $anggotaKeluarga = Warga::where('no_kk', $warga->no_kk)
            ->where('nik', '!=', $warga->nik)
            ->orderBy('nama')
            ->get();

        return view('content.warga.show', compact('warga', 'anggotaKeluarga'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $nik)
    {
        // dd($nik);
        $warga = Warga::findOrFail($nik);
        $korong = Korong::all();

        return view('content.warga.edit', compact('warga', 'korong'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $nik)
    {
        $request->validate([
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'foto.image' => 'File yang diunggah harus berupa gambar.',
            'foto.mimes' => 'Foto harus dalam format JPEG, JPG, atau PNG.',
            'foto.max' => 'Ukuran Foto maksimal adalah 2MB.',
        ]);

        $noKk = $request->input('no_kk');
        $statusBaru = $request->input('status');

        if ($statusBaru === 'perwakilan') { 
            Warga::where('no_kk', $noKk)->update(['status' => 'bukan perwakilan']);
        }

        $warga = Warga::findOrFail($nik);
        $warga->nama = $request->input('nama');
        $warga->nik = $request->input('nik');
        $warga->no_kk = $request->input('no_kk');
        $warga->jekel = $request->input('jekel');
        $warga->tmp_lahir = $request->input('tmp_lahir');
        $warga->tgl_lahir = $request->input('tgl_lahir');
        $warga->telepon = $request->input('telepon');
        $warga->alamat = $request->input('alamat');
        $warga->status = $statusBaru;
        // Set id_korong berdasarkan role user yang sedang login
        if (auth()->user()->role == 'Wali Korong') {
            $warga->id_korong = auth()->user()->id_korong;
        } else {
            $warga->id_korong = $request->input('id_korong');
        }

        // Update Foto jika ada
        if ($request->hasFile('foto')) {
            // Hapus Foto lama
            Storage::delete('images/warga/' . $warga->foto);

            // Simpan Foto baru
            $foto = $request->file('foto');
            $fotoPath = $foto->store('images/warga');
            $warga->foto = basename($fotoPath);
        }

        $warga->save();

        // Redirect back to the edit page with a success message (you can customize this)
        return back()->with('success', 'Data Warga Berhasil diubah!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $nik)
    {
        $warga = Warga::findOrFail($nik);

        // Delete the image file from storage
        if ($warga->foto) {
            Storage::delete('images/warga/' . $warga->foto);
        }

        // Delete the record from the database
        $warga->delete();

        return redirect()->route('warga-index')->with('success', 'Data Warga berhasil dihapus!');
    }

    public function export()
    {
        // Jika user adalah Wali Korong, tambahkan nama korong pada nama file
        if (auth()->user()->role == 'Wali Korong' && auth()->user()->korong) {
            $namaKorong = (auth()->user()->korong->nama_korong);
            $filename = Carbon::now()->timestamp . '_warga_' . $namaKorong . '.xls';
        } else {
            $filename = Carbon::now()->timestamp . '_format_warga.xls';
        }
        return Excel::download(new WargaExport(), $filename);
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,xls,xlsx',
        ]);

        try {
            $file = $request->file('file');
            $nama_file = $file->hashName();

            // Simpan file ke storage/app/private/excel
            $path = $file->storeAs('excel', $nama_file, 'local');  // 'local' sesuai konfigurasi Laravel 12
            $fullPath = storage_path('app/private/' . $path);

            // Cek file ada
            if (!file_exists($fullPath)) {
                throw new \Exception('File gagal disimpan di: ' . $fullPath);
            }

            // Impor file Excel
            Excel::import(new WargaMultipleImport(), $fullPath);

            // Hapus file setelah diimport
            Storage::disk('local')->delete($path);

            return redirect()->route('warga-index')->with('success', 'Data berhasil diimport!');
        } catch (\Throwable $e) {
            // Hapus file jika ada error
            if (isset($path) && Storage::disk('local')->exists($path)) {
                Storage::disk('local')->delete($path);
            }

            return redirect()->route('warga-index')->with('error', 'Gagal mengimport data: ' . $e->getMessage());
        }
    }
}
