<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use App\Models\Penilaian;
use App\Models\Periode;
use App\Models\PeriodeKriteria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PeriodeKriteriaController extends Controller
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
        try {
            $idPeriode = $request->id_periode;
            $selectedKriteria = $request->selected_kriteria;
            $bobotData = $request->bobot;

            // Validasi input
            $request->validate([
                'id_periode' => 'required|exists:periode,id',
                'selected_kriteria' => 'required|array',
                'selected_kriteria.*' => 'exists:kriteria,id',
                'bobot' => 'required|array',
                'bobot.*' => 'required|numeric|min:0',
            ]);

            DB::beginTransaction();

            try {
                // Hapus kriteria yang sudah ada untuk periode ini
                PeriodeKriteria::where('id_periode', $idPeriode)->delete();

                // Hitung base counter untuk ID pekr-YYMMDD-NNNN
                $today = now()->format('ymd');  // Format: 250513
                $todayDate = now()->format('Y-m-d');  // Format: 2025-05-13
                $baseCounter = PeriodeKriteria::lockForUpdate()
                    ->whereDate('created_at', $todayDate)
                    ->count();
                $counter = $baseCounter + 1;

                // Masukkan kriteria baru dengan bobot
                $kode_kriteria = 1;

                $periodeKriteriaData = [];
                foreach ($selectedKriteria as $idKriteria) {
                    // Pastikan kriteria memiliki bobot
                    if (!isset($bobotData[$idKriteria]) || $bobotData[$idKriteria] == '') {
                        throw new \Exception("Bobot untuk kriteria dengan ID $idKriteria kosong");
                    }

                    // Validasi batas maksimum
                    if ($counter > 9999) {
                        throw new \Exception('Batas maksimum periode kriteria harian tercapai.');
                    }

                    // Generate ID: pekr-YYMMDD-NNNN
                    $customId = sprintf('pekr-%s-%04d', $today, $counter);

                    $periodeKriteriaData[] = [
                        'id' => $customId,
                        'id_periode' => $idPeriode,
                        'id_kriteria' => $idKriteria,
                        'bobot' => $bobotData[$idKriteria],
                        'kode_kriteria' => $kode_kriteria++,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];

                    $counter++;
                }

                // Insert semua data periode_kriteria sekaligus
                if (!empty($periodeKriteriaData)) {
                    DB::table('periode_kriteria')->insert($periodeKriteriaData);
                }

                DB::commit();
                // Ambil data periode
                $periode = Periode::findOrFail($idPeriode);

                // Kirim notifikasi "kriteria_selesai"
                $status = 'kriteria_selesai';
                $notification = new \App\Notifications\PeriodeStatusNotification($periode, $status);
                $roleTarget = $notification->toDatabase(auth()->user())['role'];

                $users = \App\Models\User::wherein('role', $roleTarget)->get();

                foreach ($users as $user) {
                    $user->notify(new \App\Notifications\PeriodeStatusNotification($periode, $status));
                }

                return redirect()
                    ->route('periode-kriteria', $idPeriode)
                    ->with('success', 'Kriteria berhasil disimpan');
            } catch (\Exception $e) {
                DB::rollback();
                throw $e;
            }
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Gagal menyimpan kriteria: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $periode = Periode::findOrFail($id);

        // Periksa apakah periode memiliki penilaian terkait
        $periodeKriteriaIds = PeriodeKriteria::where('id_periode', $id)->pluck('id')->toArray();
        $hasPenilaian = false;

        if (!empty($periodeKriteriaIds)) {
            $penilaianCount = Penilaian::whereIn('id_periode_kriteria', $periodeKriteriaIds)->count();
            $hasPenilaian = ($penilaianCount > 0);
        }

        if ($hasPenilaian) {
            return redirect()->route('periode-index')->with('error', 'Periode tidak dapat dilihat karena sudah memiliki penilaian!');
        }

        $kriteria = Kriteria::all();

        // Get the saved criteria for this period
        $periodeKriteria = PeriodeKriteria::where('id_periode', $id)->get()->keyBy('id_kriteria');

        return view('content.periode.show', compact('kriteria', 'periode', 'periodeKriteria'));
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
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
