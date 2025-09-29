<?php

namespace App\Http\Controllers;

use App\Models\ArsipPenetapBantuan;
use App\Models\HasilMaut;
use App\Models\Kandidat;
use App\Models\Korong;
use App\Models\Penilaian;
use App\Models\Periode;
use App\Models\PeriodeKriteria;
use App\Models\SubKriteria;
use app\models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MAUTController extends Controller
{
    /**
     * Menangani perhitungan MAUT, tampilan hasil, dan penyimpanan ke database.
     *
     * @param Request $request
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */

     public function index()
    {
        $periode = Periode::with('bantuan')->orderByDesc('created_at')->get();
        if ($periode->isEmpty()) {
            return redirect()->route('maut-index')->with('error', 'Silakan Isi Data Periode Terlebih Dahulu.');
        }
        return view('content.metode.maut.index', compact('periode'));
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
        $data = $this->getMautData($id_periode, $id_korong);
        extract($data);  // Mengisi variabel kandidat, periodeKriteria, kriteria, normalizedWeights, matriksNormalisasi, matriksUtility, hasilAkhir, isDataSaved

        // Ambil hasil MAUT dari database
        $hasil_maut = HasilMaut::with('kandidatPenerima.warga')
            ->whereHas('kandidatPenerima', function ($query) {
                $query->where('status', 2);
            })
            ->get();

        return view('content.metode.maut.show', compact(
            'kandidat',
            'periode',
            'korong',
            'kriteria',
            'periodeKriteria',
            'id_periode',
            'id_korong',
            'normalizedWeights',
            'matriksNormalisasi',
            'matriksUtility',
            'hasilAkhir',
            'hasil_maut',
            'isDataSaved',
            'isPenilaianKosong'
        ));
    }

    /**
     * Menyimpan hasil perhitungan MAUT ke database.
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

            $data = $this->getMautData($id_periode, $id_korong);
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

            $lastId = HasilMaut::lockForUpdate()
                ->whereDate('created_at', $todayDate)
                ->max('id');

            $counter = 1;
            if ($lastId) {
                $lastNumber = (int) substr($lastId, -4);  // ambil 4 digit terakhir
                $counter = $lastNumber + 1;
            }
            $hasilMautData = [];
            $rank = 1;

            arsort($hasilAkhir);
            foreach ($hasilAkhir as $id_kandidat => $nilai) {
                $customId = sprintf('hmt-%s-%04d', $today, $counter);
                $hasilMautData[] = [
                    'id' => $customId,
                    'id_kandidat' => $id_kandidat,
                    'nilai_akhir' => $nilai,
                    'rank' => $rank,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
                $counter++;
                $rank++;
            }

            if (!empty($hasilMautData)) {
                DB::table('hasil_maut')->insert($hasilMautData);
                DB::commit();
                return redirect()->back()->with('success', 'Hasil perhitungan MAUT berhasil disimpan!');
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
     * Menghitung nilai MAUT untuk kandidat berdasarkan kriteria periode.
     *
     * @param \Illuminate\Database\Eloquent\Collection $kandidat
     * @param \Illuminate\Database\Eloquent\Collection $periodeKriteria
     * @return array
     */
    private function calculateMaut($kandidat, $periodeKriteria)
    {
        $normalizedWeights = [];
        $matriksKeputusan = [];
        $matriksNormalisasi = [];
        $matriksUtility = [];
        $hasilAkhir = [];

        // Langkah 1: Hitung bobot ternormalisasi
        $totalBobot = $periodeKriteria->sum('bobot');
        foreach ($periodeKriteria as $pk) {
            $normalizedWeights[$pk->kriteria->id] = $totalBobot ? $pk->bobot / $totalBobot : 0;
        }

        // Langkah 2: Buat matriks keputusan
        foreach ($kandidat as $kd) {
            $matriksKeputusan[$kd->id] = [];
            foreach ($periodeKriteria as $pk) {
                $kr = $pk->kriteria;
                $nilai_kandidat = null;

                $penilaian = $kd->penilaian->where('id_periode_kriteria', $pk->id)->first();
                if ($penilaian && $sk = SubKriteria::find($penilaian->id_subkriteria)) {
                    $nilai_kandidat = $sk->nilai;
                }

                $matriksKeputusan[$kd->id][$kr->id] = $nilai_kandidat ?? 0;
            }
        }

        // Langkah 3: Normalisasi menggunakan Min-Max
        foreach ($periodeKriteria as $pk) {
            $kr = $pk->kriteria;
            $nilai_kriteria = array_column($matriksKeputusan, $kr->id);

            // Hapus nilai null/0 untuk perhitungan min/max
            $nilai_valid = array_filter($nilai_kriteria, function ($val) {
                return $val !== null && $val > 0;
            });

            if (!empty($nilai_valid)) {
                $min_val = min($nilai_valid);
                $max_val = max($nilai_valid);

                foreach ($kandidat as $kd) {
                    $nilai = $matriksKeputusan[$kd->id][$kr->id];

                    if ($nilai > 0 && $max_val != $min_val) {
                        if ($kr->jenis == 'benefit') {
                            // Untuk kriteria benefit: (xi - min) / (max - min)
                            $normalized = ($nilai - $min_val) / ($max_val - $min_val);
                        } else {
                            // Untuk kriteria cost: (max - xi) / (max - min)
                            $normalized = ($max_val - $nilai) / ($max_val - $min_val);
                        }
                    } else {
                        $normalized = 0;
                    }

                    $matriksNormalisasi[$kd->id][$kr->id] = $normalized;
                }
            } else {
                // Jika tidak ada nilai valid, set semua ke 0
                foreach ($kandidat as $kd) {
                    $matriksNormalisasi[$kd->id][$kr->id] = 0;
                }
            }
        }

        // Langkah 4: Konversi ke utility (dalam MAUT sederhana, utility = nilai normalisasi)
        $matriksUtility = $matriksNormalisasi;

        // Langkah 5: Hitung hasil akhir (weighted sum)
        foreach ($kandidat as $kd) {
            $hasilAkhir[$kd->id] = 0;
            foreach ($periodeKriteria as $pk) {
                $kr = $pk->kriteria;
                $hasilAkhir[$kd->id] += $matriksUtility[$kd->id][$kr->id] * $normalizedWeights[$kr->id];
            }
        }

        arsort($hasilAkhir);
        return compact('normalizedWeights', 'matriksNormalisasi', 'matriksUtility', 'hasilAkhir');
    }

    /**
     * Memeriksa apakah hasil MAUT sudah disimpan untuk kandidat tertentu.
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
        return HasilMaut::whereIn('id_kandidat', $kandidatIds)->count() >= count($kandidatIds);
    }

    /**
     * Mengambil data yang diperlukan untuk perhitungan MAUT.
     *
     * @param int $id_periode
     * @param string $id_korong
     * @return array
     */
    private function getMautData($id_periode, $id_korong)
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
        $mautResult = ($kandidat->count() > 0 && $periodeKriteria->count() > 0 && !$isPenilaianKosong)
            ? $this->calculateMaut($kandidat, $periodeKriteria)
            : ['normalizedWeights' => [], 'matriksNormalisasi' => [], 'matriksUtility' => [], 'hasilAkhir' => []];

        return array_merge(compact('kandidat', 'periodeKriteria', 'kriteria', 'isDataSaved', 'isPenilaianKosong'), $mautResult);
    }

    /**
     * Menampilkan laporan cetak hasil MAUT.
     *
     * @param Request $request
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function cetak(Request $request)
    {
        $users = User::where('status', 2)->get();
        $id_periode = $request->id_periode;
        $id_korong = $request->id_korong;

        if (!$id_periode) {
            return redirect()->back()->with('error', 'Periode harus dipilih');
        }

        try {
            $periode = Periode::findOrFail($id_periode);
            $korong = ($id_korong && $id_korong != 'all') ? Korong::findOrFail($id_korong) : null;

            // Gunakan fungsi pembantu untuk mengambil data
            $data = $this->getMautData($id_periode, $id_korong);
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

            return view('content.cetak.maut-cetak', compact(
                'kandidat',
                'periode',
                'korong',
                'kriteria',
                'periodeKriteria',
                'id_periode',
                'id_korong',
                'normalizedWeights',
                'matriksNormalisasi',
                'matriksUtility',
                'hasilAkhir',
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
