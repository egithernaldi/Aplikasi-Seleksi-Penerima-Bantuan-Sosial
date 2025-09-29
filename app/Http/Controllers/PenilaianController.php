<?php

namespace App\Http\Controllers;

use App\Models\Kandidat;
use App\Models\Korong;
use App\Models\Kriteria;
use App\Models\KuotaKorong;
use App\Models\Penilaian;
use App\Models\Periode;
use App\Models\PeriodeKriteria;
use App\Models\SubKriteria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenilaianController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $periode = Periode::with('bantuan')->orderByDesc('created_at')->get();

        if ($periode->isEmpty()) {
            return redirect()->route('periode-index')->with('success', 'Silakan Isi Data Periode Terlebih Dahulu.');
        }

        // $kandidat = Kandidat::with(['warga', 'periode'])->whereIn('id_periode', $periode->pluck('id'))->get();

        return view('content.penilaian.index', compact('periode'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $periode = Periode::with('bantuan')->findOrFail($id);
        if ($periode->status == 'batal') {
            return redirect()
                ->route('penilaian-index')
                ->with('error', 'Periode ini telah dibatalkan.');
        }
        // if ($periode->status == 'aktif') {
        //     return redirect()->route('penilaian-index')
        //         ->with('error', 'Periode ini telah Aktif.');
        // }
        $kriteria = Kriteria::with('subkriteria')->orderBy('id', 'ASC')->get();

        $id_periode = $periode->id;  // Mengambil id_periode

        // Filter kuota korong berdasarkan role user
        if (auth()->user()->role === 'Wali Korong') {
            $kuotakorong = KuotaKorong::with(['korong', 'periode'])
                ->where('id_periode', $id_periode)
                ->where('id_korong', auth()->user()->id_korong)
                ->get();
        } else {
            $kuotakorong = KuotaKorong::with(['korong', 'periode'])
                ->where('id_periode', $id_periode)
                ->get();
        }

        return view('content.penilaian.show', compact('periode', 'kuotakorong'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request)
    {
        $id_periode = $request->id_periode;
        $id_korong = $request->id_korong;

        // Jika user adalah Wali Korong, pastikan hanya bisa akses data korong sendiri
        if (auth()->user()->role === 'Wali Korong') {
            if (auth()->user()->id_korong != $id_korong) {
                abort(404);
            }
        }

        $korong = Korong::findOrFail($id_korong);
        $periode = Periode::with('bantuan')->findOrFail($id_periode);

        // Get period-specific criteria with their weights and ordering
        $periodeKriteria = PeriodeKriteria::with(['kriteria.subkriteria'])
            ->where('id_periode', $id_periode)
            ->orderBy('kode_kriteria', 'ASC')
            ->get();

        // Get candidates with their evaluations
        $kandidat = Kandidat::with(['warga.korong'])
            ->whereHas('warga', function ($query) use ($id_korong) {
                $query->where('id_korong', $id_korong);
            })
            ->where('id_periode', $id_periode)
            // ->where('status', 2)
            ->get();

        // Load existing evaluations for each candidate
        $kandidatBelumDinilai = collect();
        $totalKandidatSudahDinilai = 0;

        foreach ($kandidat as $k) {
            $penilaian = Penilaian::where('id_kandidat', $k->id)
                ->pluck('id_subkriteria', 'id_periode_kriteria')
                ->toArray();

            $k->penilaian = $penilaian;

            // Periksa apakah semua kriteria sudah dinilai
            $sudahLengkap = true;
            foreach ($periodeKriteria as $pk) {
                if (!isset($penilaian[$pk->id])) {
                    $sudahLengkap = false;
                    break;
                }
            }

            if ($sudahLengkap) {
                $totalKandidatSudahDinilai++;
            } else {
                $kandidatBelumDinilai->push($k);
            }
        }

        return view('content.penilaian.edit', compact(
            'kandidatBelumDinilai',
            'periode',
            'korong',
            'periodeKriteria',
            'kandidat'
        ))->with([
            'total_kandidat' => $kandidat->count(),
            'total_kandidat_dinilai' => $totalKandidatSudahDinilai,
            'total_kandidat_belum_dinilai' => $kandidatBelumDinilai->count()
        ]);
    }

    public function lihat(Request $request)
    {
        $id_periode = $request->id_periode;
        $id_korong = $request->id_korong;

        // Jika user adalah Wali Korong, pastikan hanya bisa akses data korong sendiri
        if (auth()->user()->role === 'Wali Korong') {
            if (auth()->user()->id_korong != $id_korong) {
                abort(404);
            }
        }

        $korong = Korong::findOrFail($id_korong);
        $periode = Periode::with('bantuan')->findOrFail($id_periode);

        // Get period-specific criteria with their weights and ordering
        $periodeKriteria = PeriodeKriteria::with(['kriteria.subkriteria'])
            ->where('id_periode', $id_periode)
            ->orderBy('kode_kriteria', 'ASC')
            ->get();

        // Get candidates with their evaluations
        $kandidat = Kandidat::with(['warga.korong'])
            ->whereHas('warga', function ($query) use ($id_korong) {
                $query->where('id_korong', $id_korong);
            })
            ->where('id_periode', $id_periode)
            ->get();

        // Load existing evaluations and calculate scores
        $kandidatSudahDinilai = collect();
        $kandidatBelumDinilai = collect();

        foreach ($kandidat as $k) {
            $penilaian = Penilaian::where('id_kandidat', $k->id)
                ->pluck('id_subkriteria', 'id_periode_kriteria')
                ->toArray();

            $k->penilaian = $penilaian;

            // Calculate total score

            $sudahLengkap = true;

            foreach ($periodeKriteria as $pk) {
                if (isset($penilaian[$pk->id])) {
                    $subkriteria = $pk->kriteria->subkriteria->where('id', $penilaian[$pk->id])->first();
                } else {
                    $sudahLengkap = false;
                }
            }

            // Separate candidates based on evaluation status
            if ($sudahLengkap) {
                $kandidatSudahDinilai->push($k);
            } else {
                $kandidatBelumDinilai->push($k);
            }
        }

        // Sort candidates by total score (descending) for ranking
        $kandidatSudahDinilai = $kandidatSudahDinilai->sortByDesc('total_nilai')->values();

        return view('content.penilaian.lihat', compact(
            'kandidatSudahDinilai',
            'kandidatBelumDinilai',
            'periode',
            'korong',
            'periodeKriteria',
            'kandidat'
        ))->with([
            'total_kandidat' => $kandidat->count(),
            'total_kandidat_dinilai' => $kandidatSudahDinilai->count(),
            'total_kandidat_belum_dinilai' => $kandidatBelumDinilai->count()
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        try {
            // Validasi input
            $request->validate([
                'id_periode' => 'required|exists:periode,id',
                'id_subkriteria' => 'required|array',
                'id_subkriteria.*' => 'array',
                'id_subkriteria.*.*' => 'exists:sub_kriteria,id',
            ]);

            DB::beginTransaction();

            // Ambil data
            $kandidatIds = array_keys($request->id_subkriteria);

            // Hitung base counter untuk ID peni-YYMMDD-NNNN
            $today = now()->format('ymd');
            $todayDate = now()->format('Y-m-d');

            $lastIdToday = Penilaian::lockForUpdate()
                ->whereDate('created_at', $todayDate)
                ->max('id');

            // default counter
            $counter = 1;

            // kalau sudah ada data hari ini, ambil angka terakhir
            if ($lastIdToday) {
                $lastNumber = (int) substr($lastIdToday, -4);  // ambil NNNN di akhir
                $counter = $lastNumber + 1;
            }

            // Proses penilaian untuk setiap kandidat
            $penilaianData = [];
            foreach ($kandidatIds as $kandidatId) {
                $subkriteriaIds = $request->id_subkriteria[$kandidatId];

                // Hapus data penilaian yang sudah ada untuk kandidat dan periode ini
                Penilaian::where('id_kandidat', $kandidatId)->delete();

                // Buat Penilaian Baru
                foreach ($subkriteriaIds as $index => $subkriteriaId) {
                    // Pastikan subkriteria dipilih
                    if (!empty($subkriteriaId)) {
                        $subkriteria = SubKriteria::find($subkriteriaId);
                        $periodeKriteria = PeriodeKriteria::where('id_kriteria', $subkriteria->id_kriteria)
                            ->where('id_periode', $request->id_periode)
                            ->first();

                        if ($periodeKriteria) {
                            // Validasi batas maksimum
                            if ($counter > 9999) {
                                throw new \Exception('Batas maksimum penilaian harian tercapai.');
                            }

                            // Buat ID: peni-YYMMDD-NNNN
                            $customId = sprintf('peni-%s-%04d', $today, $counter);

                            $penilaianData[] = [
                                'id' => $customId,
                                'id_kandidat' => $kandidatId,
                                'id_periode_kriteria' => $periodeKriteria->id,
                                'id_subkriteria' => $subkriteriaId,
                                'keterangan' => null,
                                'created_at' => now(),
                                'updated_at' => now(),
                            ];

                            $counter++;
                        }
                    }
                }
            }

            // Insert semua data penilaian sekaligus
            if (!empty($penilaianData)) {
                DB::table('penilaian')->insert($penilaianData);
            }

            DB::commit();
            // Kirim notifikasi "penilaian_selesai"
            $periode = Periode::find($request->id_periode);
            $status = 'penilaian_selesai';
            $notification = new \App\Notifications\PeriodeStatusNotification($periode, $status);
            $roleTarget = $notification->toDatabase(auth()->user())['role'];

            $users = \App\Models\User::where('role', $roleTarget)->get();

            foreach ($users as $user) {
                $user->notify(new \App\Notifications\PeriodeStatusNotification($periode, $status));
            }
            return redirect()->back()->with('success', 'Penilaian Berhasil Disimpan');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
