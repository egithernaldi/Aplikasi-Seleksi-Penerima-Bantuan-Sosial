<?php

namespace App\Http\Controllers;

use App\Models\ArsipPenetapBantuan;
use App\Models\HasilTopsis;
use App\Models\Kandidat;
use App\Models\Korong;
use App\Models\Penilaian;
use App\Models\Periode;
use App\Models\PeriodeKriteria;
use App\Models\SubKriteria;
use app\models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TOPSISController extends Controller
{
    /**
     * Menangani perhitungan TOPSIS, tampilan hasil, dan penyimpanan ke database.
     *
     * @param Request $request
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */

    public function index(Request $request)
    {
        $periode = Periode::with('bantuan')->orderByDesc('created_at')->get();
        if ($periode->isEmpty()) {
            return redirect()->route('topsis-index')->with('error', 'Silakan Isi Data Periode Terlebih Dahulu.');
        }
        return view('content.metode.topsis.index', compact('periode'));
    }
    public function show(String $id)
    {
        $id_periode = $id;
        $periode = Periode::findOrFail($id_periode);
        $id_korong = request()->input('id_korong');

        // Jika user adalah Wali Korong, hanya tampilkan korong yang dikelola
        if (auth()->user()->role === 'Wali Korong') {
            $userKorongId = auth()->user()->id_korong;
            $korong = Korong::where('id', $userKorongId)->get();

            // Jika user mencoba akses korong lain, arahkan ke 404
            if ($id_korong && $id_korong != $userKorongId) {
                abort(404);
            }

            // Set id_korong ke korong yang dikelola jika belum diisi
            if (!$id_korong) {
                $id_korong = $userKorongId;
            }
        } else {
            $korong = Korong::all();
        }
        // Ambil data untuk TOPSIS
        $data = $this->getTopsisData($id_periode, $id_korong);
        extract($data);  // Mengisi variabel kandidat, periodeKriteria, kriteria, dll

        return view('content.metode.topsis.show', compact(
            'kandidat',
            'periode',
            'korong',
            'kriteria',
            'periodeKriteria',
            'id_periode',
            'id_korong',
            'normalisasi',
            'terbobot',
            'solusiIdealPositif',
            'solusiIdealNegatif',
            'jarakPositif',
            'jarakNegatif',
            'preferensi',
            'isDataSaved',
            'isPenilaianKosong'
        ));
    }

    /**
     * Menyimpan hasil perhitungan TOPSIS ke database.
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function save(Request $request)
    {
        $id_periode = $request->id_periode;
        $id_korong = $request->id_korong;

        try {
            $request->validate([
                'id_periode' => 'required',
                'id_korong' => 'required'
            ]);

            $data = $this->getTopsisData($id_periode, $id_korong);
            extract($data);

            if ($kandidat->isEmpty()) {
                return redirect()->back()->with('error', 'Tidak ada kandidat untuk disimpan.');
            }

            if ($isDataSaved) {
                return redirect()->back()->with('warning', 'Data hasil perhitungan sudah tersimpan sebelumnya.');
            }

            DB::beginTransaction();

            $today = now()->format('ymd');
            $todayDate = now()->format('Y-m-d');

            $lastId = HasilTopsis::lockForUpdate()
                ->whereDate('created_at', $todayDate)
                ->max('id');

            $counter = 1;
            if ($lastId) {
                $lastNumber = (int) substr($lastId, -4);  // ambil 4 digit terakhir
                $counter = $lastNumber + 1;
            }
            $hasilTopsisData = [];
            $rank = 1;

            arsort($preferensi);
            foreach ($preferensi as $id_kandidat => $nilai) {
                $customId = sprintf('htop-%s-%04d', $today, $counter);
                $hasilTopsisData[] = [
                    'id' => $customId,
                    'id_kandidat' => $id_kandidat,
                    'nilai_akhir' => $nilai,
                    'rank' => $rank,
                    'solusi_ideal_positif' => $jarakPositif[$id_kandidat],
                    'solusi_ideal_negatif' => $jarakNegatif[$id_kandidat],
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
                $counter++;
                $rank++;
            }

            if (!empty($hasilTopsisData)) {
                DB::table('hasil_topsis')->insert($hasilTopsisData);
                DB::commit();
                return redirect()->back()->with('success', 'Hasil perhitungan TOPSIS berhasil disimpan!');
            }

            DB::rollback();
            return redirect()->back()->with('error', 'Tidak ada data untuk disimpan.');
        } catch (\Exception $e) {
            if (DB::transactionLevel() > 0) {
                DB::rollback();
            }
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menyimpan: ' . $e->getMessage());
        }
    }

    /**
     * Menghitung nilai TOPSIS untuk kandidat berdasarkan kriteria periode.
     *
     * @param \Illuminate\Database\Eloquent\Collection $kandidat
     * @param \Illuminate\Database\Eloquent\Collection $periodeKriteria
     * @return array
     */
    private function calculateTopsis($kandidat, $periodeKriteria)
    {
        $decisionMatrix = [];
        $normalisasi = [];
        $terbobot = [];
        $solusiIdealPositif = [];
        $solusiIdealNegatif = [];
        $jarakPositif = [];
        $jarakNegatif = [];
        $preferensi = [];

        // Langkah 1: Buat matriks keputusan
        foreach ($kandidat as $kd) {
            $decisionMatrix[$kd->id] = [];
            foreach ($periodeKriteria as $pk) {
                $kr = $pk->kriteria;
                $nilai_kandidat = null;
                $penilaian = $kd->penilaian->where('id_periode_kriteria', $pk->id)->first();

                if ($penilaian && $sk = SubKriteria::find($penilaian->id_subkriteria)) {
                    $nilai_kandidat = $sk->nilai;
                }
                $decisionMatrix[$kd->id][$kr->id] = $nilai_kandidat ?: 0;
            }
        }   

        // Langkah 2: Normalisasi
        $sumSquares = [];
        foreach ($periodeKriteria as $pk) {
            $kr = $pk->kriteria;
            $sumSquares[$kr->id] = 0;
            foreach ($kandidat as $kd) {
                $nilai = $decisionMatrix[$kd->id][$kr->id];
                $sumSquares[$kr->id] += pow($nilai, 2);
            }
            $sumSquares[$kr->id] = sqrt($sumSquares[$kr->id]);
        }

        foreach ($kandidat as $kd) {
            $normalisasi[$kd->id] = [];
            foreach ($periodeKriteria as $pk) {
                $kr = $pk->kriteria;
                $normalisasi[$kd->id][$kr->id] = $sumSquares[$kr->id] != 0
                    ? $decisionMatrix[$kd->id][$kr->id] / $sumSquares[$kr->id]
                    : 0;
            }
        }

        // Langkah 3: Matriks terbobot
        foreach ($kandidat as $kd) {
            $terbobot[$kd->id] = [];
            foreach ($periodeKriteria as $pk) {
                $kr = $pk->kriteria;
                $terbobot[$kd->id][$kr->id] = $normalisasi[$kd->id][$kr->id] * ($pk->bobot / 100);
            }
        }

        // Langkah 4: Solusi ideal positif dan negatif
        foreach ($periodeKriteria as $pk) {
            $kr = $pk->kriteria;
            $values = [];
            foreach ($kandidat as $kd) {
                $values[] = $terbobot[$kd->id][$kr->id];
            }
            $solusiIdealPositif[$kr->id] = $kr->jenis == 'benefit' ? max($values) : min($values);
            $solusiIdealNegatif[$kr->id] = $kr->jenis == 'benefit' ? min($values) : max($values);
        }

        // Langkah 5: Jarak ke solusi ideal
        foreach ($kandidat as $kd) {
            $jarakPositif[$kd->id] = 0;
            $jarakNegatif[$kd->id] = 0;
            foreach ($periodeKriteria as $pk) {
                $kr = $pk->kriteria;
                $jarakPositif[$kd->id] += pow($terbobot[$kd->id][$kr->id] - $solusiIdealPositif[$kr->id], 2);
                $jarakNegatif[$kd->id] += pow($terbobot[$kd->id][$kr->id] - $solusiIdealNegatif[$kr->id], 2);
            }
            $jarakPositif[$kd->id] = sqrt($jarakPositif[$kd->id]);
            $jarakNegatif[$kd->id] = sqrt($jarakNegatif[$kd->id]);
        }

        // Langkah 6: Nilai preferensi
        foreach ($kandidat as $kd) {
            $denominator = $jarakPositif[$kd->id] + $jarakNegatif[$kd->id];
            $preferensi[$kd->id] = $denominator != 0 ? $jarakNegatif[$kd->id] / $denominator : 0;
        }

        arsort($preferensi);

        return compact(
            'decisionMatrix',
            'normalisasi',
            'terbobot',
            'solusiIdealPositif',
            'solusiIdealNegatif',
            'jarakPositif',
            'jarakNegatif',
            'preferensi'
        );
    }

    /**
     * Memeriksa apakah hasil TOPSIS sudah disimpan untuk kandidat tertentu.
     *
     * @param \Illuminate\Database\Eloquent\Collection $kandidat
     * @return bool
     */
    private function cekhasil($kandidat)
    {
        if ($kandidat->isEmpty()) {
            return false;
        }

        $kandidatIds = $kandidat->pluck('id')->toArray();
        return HasilTopsis::whereIn('id_kandidat', $kandidatIds)->count() >= count($kandidatIds);
    }

    /**
     * Mengambil data yang diperlukan untuk perhitungan TOPSIS.
     *
     * @param int $id_periode
     * @param string $id_korong
     * @return array
     */
    private function getTopsisData($id_periode, $id_korong)
    {
        $periodeKriteria = PeriodeKriteria::with(['kriteria.subkriteria'])
            ->where('id_periode', $id_periode)
            ->orderBy('id', 'ASC')
            ->get();

        $kriteria = $periodeKriteria->map(function ($pk) {
            $k = $pk->kriteria;
            $k->bobot = $pk->bobot;
            return $k;
        });

        $kandidat = Kandidat::with(['warga.korong'])->where('status', 2);
        if ($id_korong == 'all') {
            $kandidat = $kandidat->where('id_periode', $id_periode);
        } else {
            $kandidat = $kandidat->whereHas('warga', function ($query) use ($id_korong) {
                $query->where('id_korong', $id_korong);
            })->where('id_periode', $id_periode);
        }
        $kandidat = $kandidat->get();

        // Inisialisasi variabel untuk mengecek apakah kandidat belum dinilai
        $isPenilaianKosong = false;

        if ($kandidat->count() > 0) {
            foreach ($kandidat as $k) {
                $k->penilaian = Penilaian::where('id_kandidat', $k->id)
                    ->join('periode_kriteria', 'penilaian.id_periode_kriteria', '=', 'periode_kriteria.id')
                    ->where('periode_kriteria.id_periode', $id_periode)
                    ->select('penilaian.*', 'periode_kriteria.id_kriteria')
                    ->get();

                // Cek apakah kandidat memiliki penilaian
                if ($k->penilaian->isEmpty()) {
                    $isPenilaianKosong = true;
                }
            }
        }

        $isDataSaved = $this->cekhasil($kandidat);
        $topsisResult = ($kandidat->count() > 0 && $periodeKriteria->count() > 0 && !$isPenilaianKosong)
            ? $this->calculateTopsis($kandidat, $periodeKriteria)
            : [
                'decisionMatrix' => [],
                'normalisasi' => [],
                'terbobot' => [],
                'solusiIdealPositif' => [],
                'solusiIdealNegatif' => [],
                'jarakPositif' => [],
                'jarakNegatif' => [],
                'preferensi' => []
            ];

        return array_merge(compact('kandidat', 'periodeKriteria', 'kriteria', 'isDataSaved', 'isPenilaianKosong'), $topsisResult);
    }

    /**
     * Menampilkan laporan cetak hasil TOPSIS.
     *
     * @param Request $request
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function cetak(Request $request)
    {
        $id_periode = $request->id_periode;
        $id_korong = $request->id_korong;

        if (!$id_periode) {
            return redirect()->back()->with('error', 'Periode harus dipilih');
        }

        try {
            $periode = Periode::findOrFail($id_periode);
            $korong = ($id_korong && $id_korong != 'all') ? Korong::findOrFail($id_korong) : null;

            // Gunakan fungsi pembantu untuk mengambil data
            $data = $this->getTopsisData($id_periode, $id_korong);
            extract($data);
            // Pastikan $users ada, jika tidak, ambil secara manual
            if (!isset($users)) {
                $users = User::with('korong')->get();
            }

            // Inisialisasi variabel wali
            $waliNagari = null;
            $waliKorong = null;

            // Coba ambil data dari arsip_penetap_bantuan jika korong dipilih
            if ($korong) {
                $arsipPenetap = ArsipPenetapBantuan::with(['waliNagari', 'waliKorong'])
                    ->where('id_periode', $id_periode)
                    ->where('id_korong', $korong->id)
                    ->first();

                if ($arsipPenetap) {
                    $waliNagari = $arsipPenetap->waliNagari;
                    $waliKorong = $arsipPenetap->waliKorong;
                }
            }

            // Fallback jika data arsip tidak ada
            if (!$waliNagari) {
                $waliNagari = collect($users)->firstWhere('role', 'Wali Nagari');
            }

            if (!$waliKorong && $korong) {
                $waliKorong = collect($users)->first(function ($user) use ($korong) {
                    return $user->role == 'Wali Korong' &&
                        isset($user->korong) &&
                        $user->korong->nama_korong == $korong->nama_korong;
                });
            }

            return view('content.cetak.topsis-cetak', compact(
                'kandidat',
                'periode',
                'korong',
                'kriteria',
                'periodeKriteria',
                'id_periode',
                'id_korong',
                'normalisasi',
                'terbobot',
                'solusiIdealPositif',
                'solusiIdealNegatif',
                'jarakPositif',
                'jarakNegatif',
                'preferensi',
                'users',
                'waliNagari',
                'waliKorong',
                'arsipPenetap',
            ));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
