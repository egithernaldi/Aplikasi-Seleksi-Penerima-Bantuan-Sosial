<?php

namespace App\Http\Controllers;

use App\Models\ArsipPenetapBantuan;
use App\Models\HasilSaw;
use App\Models\Kandidat;
use App\Models\Korong;
use App\Models\Penilaian;
use App\Models\Periode;
use App\Models\PeriodeKriteria;
use App\Models\SubKriteria;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SAWController extends Controller
{
    /**
     * Menangani perhitungan SAW, tampilan hasil, dan penyimpanan ke database.
     *
     * @param Request $request
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function index()
    {
        $periode = Periode::with('bantuan')->orderByDesc('created_at')->get();
        if ($periode->isEmpty()) {
            return redirect()->route('saw-index')->with('error', 'Silakan Isi Data Periode Terlebih Dahulu.');
        }
        return view('content.metode.saw.index', compact('periode'));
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

        $data = $this->getSawData($id_periode, $id_korong);
        extract($data);  // Mengisi variabel kandidat, periodeKriteria, kriteria, normalisasi, preferensi, max_min, isDataSaved, isPenilaianKosong

        // Ambil hasil SAW dari database untuk periode dan korong yang dipilih
        $hasil_saw = HasilSaw::with('kandidatPenerima.warga')
            ->whereHas('kandidatPenerima', function ($query) use ($id_periode, $id_korong) {
                $query->where('id_periode', $id_periode);
                if ($id_korong) {
                    $query->whereHas('warga', function ($q) use ($id_korong) {
                        $q->where('id_korong', $id_korong);
                    });
                }
            })
            ->get();

        return view('content.metode.saw.show', compact(
            'kandidat',
            'periode',
            'korong',
            'kriteria',
            'periodeKriteria',
            'id_periode',
            'id_korong',
            'normalisasi',
            'preferensi',
            'max_min',
            'hasil_saw',
            'isDataSaved',
            'isPenilaianKosong'
        ));
    }

    /**
     * Menyimpan hasil perhitungan SAW ke database.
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

            $data = $this->getSawData($id_periode, $id_korong);
            extract($data);

            if ($kandidat->isEmpty()) {
                return redirect()->back()->with('error', 'Tidak ada kandidat untuk disimpan.');
            }

            DB::beginTransaction();
            $today = now()->format('ymd');
            $todayDate = now()->format('Y-m-d');

            $lastId = HasilSaw::lockForUpdate()
                ->whereDate('created_at', $todayDate)
                ->max('id');

            $counter = 1;
            if ($lastId) {
                $lastNumber = (int) substr($lastId, -4);  // ambil 4 digit terakhir
                $counter = $lastNumber + 1;
            }
            $hasilSawData = [];
            $rank = 1;

            arsort($preferensi);
            foreach ($preferensi as $id_kandidat => $nilai) {
                $customId = sprintf('hsaw-%s-%04d', $today, $counter);
                $hasilSawData[] = [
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

            if (!empty($hasilSawData)) {
                DB::table('hasil_saw')->insert($hasilSawData);
                DB::commit();
                return redirect()->back()->with('success', 'Hasil perhitungan SAW berhasil disimpan!');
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
     * Menghitung nilai SAW untuk kandidat berdasarkan kriteria periode.
     *
     * @param \Illuminate\Database\Eloquent\Collection $kandidat
     * @param \Illuminate\Database\Eloquent\Collection $periodeKriteria
     * @return array
     */
    private function calculateSaw($kandidat, $periodeKriteria)
    {
        $max_min = [];
        $normalisasi = [];
        $preferensi = [];

        foreach ($periodeKriteria as $pk) {
            $kr = $pk->kriteria;
            $nilai_kriteria = [];

            foreach ($kandidat as $item) {
                foreach ($item->penilaian as $nilai) {
                    if ($nilai->id_periode_kriteria == $pk->id) {
                        $sk = SubKriteria::find($nilai->id_subkriteria);
                        if ($sk) {
                            $nilai_kriteria[] = $sk->nilai;
                        }
                    }
                }
            }

            if (!empty($nilai_kriteria)) {
                $max_min[$kr->id] = [
                    'max' => max($nilai_kriteria),
                    'min' => min($nilai_kriteria),
                    'jenis' => $kr->jenis
                ];
            }
        }

        foreach ($kandidat as $kd) {
            $normalisasi[$kd->id] = [];
            foreach ($periodeKriteria as $pk) {
                $kr = $pk->kriteria;
                $nilai_kandidat = null;

                $penilaian = $kd->penilaian->where('id_periode_kriteria', $pk->id)->first();
                if ($penilaian && $sk = SubKriteria::find($penilaian->id_subkriteria)) {
                    $nilai_kandidat = $sk->nilai;
                }

                $normalisasi[$kd->id][$kr->id] = ($nilai_kandidat !== null && isset($max_min[$kr->id]))
                    ? ($max_min[$kr->id]['jenis'] == 'benefit'
                        ? $nilai_kandidat / $max_min[$kr->id]['max']
                        : $max_min[$kr->id]['min'] / $nilai_kandidat)
                    : 0;
            }
        }

        foreach ($kandidat as $kd) {
            $preferensi[$kd->id] = 0;
            foreach ($periodeKriteria as $pk) {
                $kr = $pk->kriteria;
                $preferensi[$kd->id] += $normalisasi[$kd->id][$kr->id] * ($pk->bobot / 100);
            }
        }

        arsort($preferensi);
        return compact('max_min', 'normalisasi', 'preferensi');
    }

    /**
     * Memeriksa apakah hasil SAW sudah disimpan untuk kandidat tertentu.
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
        return HasilSaw::whereIn('id_kandidat', $kandidatIds)->count() >= count($kandidatIds);
    }

    /**
     * Mengambil data yang diperlukan untuk perhitungan SAW.
     *
     * @param int $id_periode
     * @param string $id_korong
     * @return array
     */
    private function getSawData($id_periode, $id_korong)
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
        $sawResult = ($kandidat->count() > 0 && $periodeKriteria->count() > 0 && !$isPenilaianKosong)
            ? $this->calculateSaw($kandidat, $periodeKriteria)
            : ['normalisasi' => [], 'preferensi' => [], 'max_min' => []];

        return array_merge(
            compact('kandidat', 'periodeKriteria', 'kriteria', 'isDataSaved', 'isPenilaianKosong'),
            [
                'normalisasi' => $sawResult['normalisasi'] ?? [],
                'preferensi' => $sawResult['preferensi'] ?? [],
                'max_min' => $sawResult['max_min'] ?? [],
            ]
        );
    }

    /**
     * Menampilkan laporan cetak hasil SAW.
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

            // Ambil data SAW
            $data = $this->getSawData($id_periode, $id_korong);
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

            return view('content.cetak.saw-cetak', compact(
                'kandidat',
                'periode',
                'korong',
                'kriteria',
                'periodeKriteria',
                'id_periode',
                'id_korong',
                'normalisasi',
                'preferensi',
                'max_min',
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
