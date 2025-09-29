<?php
namespace App\Http\Controllers;

use App\Models\ArsipPenetapBantuan;
use App\Models\HasilMaut;
use App\Models\HasilSaw;
use App\Models\HasilTopsis;
use App\Models\Kandidat;
use App\Models\Korong;
use App\Models\KuotaKorong;
use App\Models\PenerimaBantuan;
use App\Models\Periode;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenerimaBantuanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $periode = Periode::with('bantuan')->orderByDesc('created_at')->get();
        if ($periode->isEmpty()) {
            return redirect()->route('penerima-bantuan-index')->with('error', 'Silakan Isi Data Periode Terlebih Dahulu.');
        }
        return view('content.penerima.index', compact('periode'));
    }

    public function show(String $id)
    {
        $id_periode = $id;
        $periode = Periode::with('bantuan')->findOrFail($id_periode);
        $id_korong = request()->input('id_korong');

        $kandidat = [];
        $kriteria = [];
        $isDataSaved = false;
        $kuotaKorong = 0;
        $isCalculationComplete = true;  // New variable to track if all calculations are complete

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

        if ($id_periode && $id_korong) {
            // Ambil kuota korong untuk periode dan korong yang dipilih
            $kuotaData = KuotaKorong::where('id_periode', $id_periode)
                ->where('id_korong', $id_korong)
                ->first();

            $kuotaKorong = $kuotaData ? (int) $kuotaData->jumlah_kuota : 0;

            // Ambil data kandidat untuk periode dan korong yang dipilih, hanya yang berstatus = 2
            $kandidatQuery = Kandidat::with(['warga'])
                ->where('id_periode', $id_periode)
                ->where('status', 2)
                ->whereHas('warga', function ($query) use ($id_korong) {
                    $query->where('id_korong', $id_korong);
                });

            $kandidat = $kandidatQuery->get();

            // Cek apakah data sudah tersimpan di tabel penerima_bantuan
            $isDataSaved = PenerimaBantuan::whereHas('kandidatPenerima', function ($query) use ($id_periode, $id_korong) {
                $query
                    ->where('id_periode', $id_periode)
                    ->whereHas('warga', function ($q) use ($id_korong) {
                        $q->where('id_korong', $id_korong);
                    });
            })->exists();

            // Cek apakah semua metode perhitungan sudah lengkap
            if ($kandidat->count() > 0) {
                foreach ($kandidat as $item) {
                    $hasilSaw = HasilSaw::where('id_kandidat', $item->id)->first();
                    $hasilTopsis = HasilTopsis::where('id_kandidat', $item->id)->first();
                    $hasilMaut = HasilMaut::where('id_kandidat', $item->id)->first();

                    // Jika salah satu metode tidak ada, set isCalculationComplete ke false
                    if (!$hasilSaw || !$hasilTopsis || !$hasilMaut) {
                        $isCalculationComplete = false;
                        break;
                    }
                }

                // Hanya proses kandidat jika semua perhitungan lengkap
                if ($isCalculationComplete) {
                    $kandidat = $kandidat->map(function ($item) {
                        // Ambil hasil SAW
                        $hasilSaw = HasilSaw::where('id_kandidat', $item->id)->first();
                        $item->nilai_saw = $hasilSaw ? $hasilSaw->nilai_akhir : 0;

                        // Ambil hasil TOPSIS
                        $hasilTopsis = HasilTopsis::where('id_kandidat', $item->id)->first();
                        $item->nilai_topsis = $hasilTopsis ? $hasilTopsis->nilai_akhir : 0;

                        // Ambil hasil MAUT
                        $hasilMaut = HasilMaut::where('id_kandidat', $item->id)->first();
                        $item->nilai_maut = $hasilMaut ? $hasilMaut->nilai_akhir : 0;

                        // Hitung nilai gabungan (rata-rata dari ketiga metode)
                        $item->nilai_gabungan = ($item->nilai_saw + $item->nilai_topsis + $item->nilai_maut) / 3;

                        return $item;
                    });

                    // Urutkan berdasarkan nilai gabungan tertinggi
                    $kandidat = $kandidat->sortByDesc('nilai_gabungan')->values();

                    // Tambahkan ranking dan status rekomendasi
                    $kandidat = $kandidat->map(function ($item, $index) use ($kuotaKorong) {
                        $item->ranking = $index + 1;

                        // Tentukan status rekomendasi berdasarkan kuota
                        if ($kuotaKorong > 0) {
                            $item->status_rekomendasi = ($index + 1) <= $kuotaKorong ? 'Direkomendasikan' : 'Tidak Direkomendasikan';
                            $item->badge_class = ($index + 1) <= $kuotaKorong ? 'bg-success' : 'bg-danger';
                        } else {
                            $item->status_rekomendasi = 'Kuota Belum Ditetapkan';
                            $item->badge_class = 'bg-warning';
                        }

                        return $item;
                    });
                }
            }
        }

        return view('content.penerima.show', compact(
            'kandidat',
            'kriteria',
            'id_periode',
            'id_korong',
            'periode',
            'korong',
            'isDataSaved',
            'kuotaKorong',
            'isCalculationComplete'  // Pass the new variable to the view
        ));
    }

    /**
     * Print report
     */
    public function cetak(Request $request)
    {
        $id_periode = $request->id_periode;
        $id_korong = $request->id_korong;

        // Ambil data periode
        $periode = Periode::with('bantuan')->find($id_periode);

        if (!$periode) {
            abort(404, 'Periode tidak ditemukan');
        }

        // Jika user adalah Wali Korong, hanya bisa cetak korong sendiri
        if (auth()->user()->role === 'Wali Korong') {
            $userKorongId = auth()->user()->id_korong;

            // Jika ada id_korong dan bukan korong yang dikelola, redirect ke 404
            if ($id_korong && $id_korong != $userKorongId) {
                abort(404);
            }

            // Set id_korong ke korong yang dikelola
            $id_korong = $userKorongId;

            // Ambil data korong dan kuota
            $korong = Korong::find($id_korong);
            $kuotaData = KuotaKorong::where('id_periode', $id_periode)
                ->where('id_korong', $id_korong)
                ->first();

            $kuotaKorong = $kuotaData ? (int) $kuotaData->jumlah_kuota : 0;

            // Ambil data hasil penerima untuk korong tersebut
            $hasilPenerima = PenerimaBantuan::whereHas('kandidatPenerima', function ($query) use ($id_periode, $id_korong) {
                $query
                    ->where('id_periode', $id_periode)
                    ->whereHas('warga', function ($q) use ($id_korong) {
                        $q->where('id_korong', $id_korong);
                    });
            })->with(['kandidatPenerima.warga'])->orderBy('ranking')->get();

            // Ambil data arsip penetap bantuan
            $arsipPenetap = ArsipPenetapBantuan::where('id_periode', $id_periode)
                ->where('id_korong', $id_korong)
                ->with(['waliNagari', 'waliKorong'])
                ->first();

            return view('content.penerima.cetak', compact(
                'periode',
                'korong',
                'hasilPenerima',
                'kuotaKorong',
                'arsipPenetap'
            ));
        } else {
            // Untuk selain Wali Korong
            if ($id_korong) {
                // Cetak satu korong saja
                $korong = Korong::find($id_korong);

                if (!$korong) {
                    abort(404, 'Korong tidak ditemukan');
                }

                $kuotaData = KuotaKorong::where('id_periode', $id_periode)
                    ->where('id_korong', $id_korong)
                    ->first();

                $kuotaKorong = $kuotaData ? (int) $kuotaData->jumlah_kuota : 0;

                $hasilPenerima = PenerimaBantuan::whereHas('kandidatPenerima', function ($query) use ($id_periode, $id_korong) {
                    $query
                        ->where('id_periode', $id_periode)
                        ->whereHas('warga', function ($q) use ($id_korong) {
                            $q->where('id_korong', $id_korong);
                        });
                })->with(['kandidatPenerima.warga'])->orderBy('ranking')->get();

                // Ambil data arsip penetap bantuan
                $arsipPenetap = ArsipPenetapBantuan::where('id_periode', $id_periode)
                    ->where('id_korong', $id_korong)
                    ->with(['waliNagari', 'waliKorong'])
                    ->first();

                return view('content.penerima.cetak', compact(
                    'periode',
                    'korong',
                    'hasilPenerima',
                    'kuotaKorong',
                    'arsipPenetap'
                ));
            } else {
                // Cetak semua korong
                $semuaKorong = Korong::with(['kuotaKorong' => function ($query) use ($id_periode) {
                    $query->where('id_periode', $id_periode);
                }])->get();

                $dataPerKorong = [];

                // Ambil wali nagari (hanya satu untuk semua korong)
                $arsipWaliNagari = ArsipPenetapBantuan::where('id_periode', $id_periode)
                    ->with('waliNagari')
                    ->first();
                $waliNagari = $arsipWaliNagari ? $arsipWaliNagari->waliNagari : null;

                foreach ($semuaKorong as $korong) {
                    $kuotaData = $korong->kuotaKorong->first();
                    $kuotaKorong = $kuotaData ? (int) $kuotaData->jumlah_kuota : 0;

                    $hasilPenerima = PenerimaBantuan::whereHas('kandidatPenerima', function ($query) use ($id_periode, $korong) {
                        $query
                            ->where('id_periode', $id_periode)
                            ->whereHas('warga', function ($q) use ($korong) {
                                $q->where('id_korong', $korong->id);
                            });
                    })->with(['kandidatPenerima.warga'])->orderBy('ranking')->get();

                    // Ambil data arsip penetap bantuan untuk korong ini
                    $arsipPenetap = ArsipPenetapBantuan::where('id_periode', $id_periode)
                        ->where('id_korong', $korong->id)
                        ->with(['waliKorong'])  // hanya waliKorong, waliNagari sudah diambil di atas
                        ->first();

                    if ($hasilPenerima->count() > 0) {
                        $dataPerKorong[] = [
                            'korong' => $korong,
                            'kuota' => $kuotaKorong,
                            'hasil' => $hasilPenerima,
                            'arsip_penetap' => $arsipPenetap
                        ];
                    }
                }

                // Ambil no_surat dari salah satu arsip (karena dalam satu periode sama semua)
                $noSurat = null;
                if (!empty($dataPerKorong)) {
                    $arsipPertama = ArsipPenetapBantuan::where('id_periode', $id_periode)->first();
                    $noSurat = $arsipPertama ? $arsipPertama->no_surat : null;
                }

                return view('content.cetak.penerima-cetaksemua', [
                    'periode' => $periode,
                    'dataPerKorong' => $dataPerKorong,
                    'noSurat' => $noSurat,
                    'waliNagari' => $waliNagari
                ]);
            }
        }
    }

    /**
     * Save the final results
     */
    public function save(Request $request)
    {
        $id_periode = $request->id_periode;
        $id_korong = $request->id_korong;

        try {
            DB::beginTransaction();

            // Pastikan arsip sudah ada, jika belum buat baru
            $this->autoGenerateArsipForNewKorong($id_periode, $id_korong);

            // Ambil kuota korong
            $kuotaData = KuotaKorong::where('id_periode', $id_periode)
                ->where('id_korong', $id_korong)
                ->first();

            $kuotaKorong = $kuotaData ? (int) $kuotaData->jumlah_kuota : 0;

            // Ambil data kandidat untuk periode dan korong yang dipilih
            $kandidat = Kandidat::with(['warga'])
                ->where('id_periode', $id_periode)
                ->whereHas('warga', function ($query) use ($id_korong) {
                    $query->where('id_korong', $id_korong);
                })
                ->get();

            $kandidatData = [];

            foreach ($kandidat as $item) {
                // Ambil hasil dari masing-masing metode
                $hasilSaw = HasilSaw::where('id_kandidat', $item->id)->first();
                $hasilTopsis = HasilTopsis::where('id_kandidat', $item->id)->first();
                $hasilMaut = HasilMaut::where('id_kandidat', $item->id)->first();

                $nilaiSaw = $hasilSaw ? $hasilSaw->nilai_akhir : 0;
                $nilaiTopsis = $hasilTopsis ? $hasilTopsis->nilai_akhir : 0;
                $nilaiMaut = $hasilMaut ? $hasilMaut->nilai_akhir : 0;

                // Hitung nilai gabungan
                $nilaiGabungan = ($nilaiSaw + $nilaiTopsis + $nilaiMaut) / 3;

                $kandidatData[] = [
                    'kandidat' => $item,
                    'nilai_saw' => $nilaiSaw,
                    'nilai_topsis' => $nilaiTopsis,
                    'nilai_maut' => $nilaiMaut,
                    'nilai_gabungan' => $nilaiGabungan
                ];
            }

            // Urutkan berdasarkan nilai gabungan tertinggi
            usort($kandidatData, function ($a, $b) {
                return $b['nilai_gabungan'] <=> $a['nilai_gabungan'];
            });

            // Simpan data dengan ranking dan status rekomendasi
            foreach ($kandidatData as $index => $data) {
                $ranking = $index + 1;
                $statusRekomendasi = ($kuotaKorong > 0 && $ranking <= $kuotaKorong) ? 'Direkomendasikan' : 'Tidak Direkomendasikan';

                // Generate unique ID jika belum ada
                $existingRecord = PenerimaBantuan::where('id_kandidat', $data['kandidat']->id)->first();
                $recordId = $existingRecord ? $existingRecord->id : 'PB' . time() . rand(100, 999);

                // Simpan ke tabel penerima_bantuan
                PenerimaBantuan::updateOrCreate(
                    ['id_kandidat' => $data['kandidat']->id],
                    [
                        'id' => $recordId,
                        'nilai_saw' => $data['nilai_saw'],
                        'nilai_topsis' => $data['nilai_topsis'],
                        'nilai_maut' => $data['nilai_maut'],
                        'nilai_gabungan' => $data['nilai_gabungan'],
                        'ranking' => $ranking,
                        'status_rekomendasi' => $statusRekomendasi
                    ]
                );
            }

            // Setelah proses simpan, update no_surat jika sebelumnya kosong
            // Cek apakah ada arsip di periode ini yang no_surat-nya sudah diisi
            $noSuratTerisi = DB::table('arsip_penetap_bantuan')
                ->where('id_periode', $id_periode)
                ->whereNotNull('no_surat')
                ->where('no_surat', '!=', '')
                ->value('no_surat');

            if ($noSuratTerisi) {
                // Update arsip yang no_surat-nya masih null/kosong di periode ini
                DB::table('arsip_penetap_bantuan')
                    ->where('id_periode', $id_periode)
                    ->where(function($q) {
                        $q->whereNull('no_surat')->orWhere('no_surat', '');
                    })
                    ->update([
                        'no_surat' => $noSuratTerisi,
                        'updated_at' => now()
                    ]);
            }

            DB::commit();

            $periode = Periode::with('bantuan')->findOrFail($id_periode);
            $status = 'penerima_ditetapkan';
            $notification = new \App\Notifications\PeriodeStatusNotification($periode, $status);
            $roleTarget = $notification->toDatabase(auth()->user())['role'];

            $users = User::wherein('role', $roleTarget)->get();

            foreach ($users as $user) {
                $user->notify(new \App\Notifications\PeriodeStatusNotification($periode, $status));
            }

            return redirect()->back()->with('success', 'Data hasil perhitungan berhasil disimpan!');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage());
        }
    }

    /**
     * Auto-generate arsip untuk korong baru dengan logika nomor surat berdasarkan periode
     */
    public function autoGenerateArsipForNewKorong($id_periode, $id_korong)
    {
        try {
            // Cek apakah sudah ada arsip untuk korong ini di periode ini
            $existingArsip = DB::table('arsip_penetap_bantuan')
                ->where('id_periode', $id_periode)
                ->where('id_korong', $id_korong)
                ->first();

            if ($existingArsip) {
                \Log::info("Arsip already exists for periode: {$id_periode}, korong: {$id_korong}");
                return;  // Sudah ada, tidak perlu buat baru
            }

            // Ambil no_surat dari arsip manapun yang ada di periode yang sama dan sudah terisi
            $existingNoSurat = DB::table('arsip_penetap_bantuan')
                ->where('id_periode', $id_periode)
                ->whereNotNull('no_surat')
                ->where('no_surat', '!=', '')
                ->value('no_surat');  // Ambil yang sudah terisi, jika ada

            // Ambil wali nagari dan wali korong
            $wali_nagari = DB::table('users')->where('role', 'Wali Nagari')->first();
            $wali_korong = DB::table('users')
                ->where('role', 'Wali Korong')
                ->where('id_korong', $id_korong)
                ->first();

            if ($wali_nagari && $wali_korong) {
                DB::table('arsip_penetap_bantuan')->insert([
                    'id' => 'ARS' . time() . rand(100, 999),
                    'id_periode' => $id_periode,
                    'id_korong' => $id_korong,
                    'id_wali_nagari' => $wali_nagari->id,
                    'id_wali_korong' => $wali_korong->id,
                    'no_surat' => $existingNoSurat,  // COPY dari yang sudah ada (hanya jika sudah terisi)
                    'created_at' => now(),
                    'updated_at' => now()
                ]);

                if ($existingNoSurat) {
                    \Log::info("Auto-generated arsip with copied no_surat: {$existingNoSurat} for periode: {$id_periode}, korong: {$id_korong}");
                } else {
                    \Log::info("Auto-generated arsip with null/empty no_surat for periode: {$id_periode}, korong: {$id_korong}");
                }
            } else {
                \Log::warning("Cannot auto-generate arsip: Wali Nagari or Wali Korong not found for korong: {$id_korong}");
            }
        } catch (\Exception $e) {
            \Log::error('Failed to auto-generate arsip: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Method updateNoSurat tetap sama, karena sudah update semua arsip dalam periode yang sama
     */
    public function updateNoSurat(Request $request)
    {
        $request->validate([
            'id_periode' => 'required|string',
            'no_surat' => 'required|string|max:50'
        ]);

        try {
            DB::beginTransaction();

            // Update semua arsip dalam periode yang sama dengan nomor surat yang sama
            $updated = DB::table('arsip_penetap_bantuan')
                ->where('id_periode', $request->id_periode)
                ->update([
                    'no_surat' => $request->no_surat,
                    'updated_at' => now()
                ]);

            DB::commit();

            \Log::info("Updated no_surat: {$request->no_surat} for all korong in periode: {$request->id_periode}. Affected rows: {$updated}");

            return response()->json([
                'status' => 'success',
                'message' => 'Nomor surat berhasil disimpan untuk semua korong dalam periode ini'
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            \Log::error('Failed to update no_surat: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Gagal menyimpan nomor surat: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Check status nomor surat untuk periode
     */
    public function checkNoSurat(Request $request)
    {
        $id_periode = $request->id_periode;
        $id_korong = $request->id_korong;

        try {
            // Selalu cek berdasarkan periode saja (tidak peduli korong)
            // Karena dalam satu periode, semua korong harus punya nomor surat yang sama
            $arsip = DB::table('arsip_penetap_bantuan')
                ->where('id_periode', $id_periode)
                ->whereNotNull('no_surat')
                ->where('no_surat', '!=', '')
                ->first();

            if (!$arsip) {
                // Cek apakah ada arsip untuk periode ini tapi no_surat masih kosong
                $arsipKosong = DB::table('arsip_penetap_bantuan')
                    ->where('id_periode', $id_periode)
                    ->first();

                if ($arsipKosong) {
                    return response()->json([
                        'status' => 'empty',
                        'message' => 'Nomor surat belum diisi untuk periode ini',
                        'data' => [
                            'periode_id' => $id_periode,
                            'arsip_id' => $arsipKosong->id
                        ]
                    ]);
                } else {
                    return response()->json([
                        'status' => 'not_found',
                        'message' => 'Data arsip belum tersedia untuk periode ini',
                        'data' => [
                            'periode_id' => $id_periode
                        ]
                    ]);
                }
            }

            return response()->json([
                'status' => 'complete',
                'message' => 'Nomor surat sudah lengkap',
                'data' => [
                    'no_surat' => $arsip->no_surat
                ]
            ]);
        } catch (\Exception $e) {
            \Log::error('Error checking no_surat: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan saat memeriksa nomor surat'
            ], 500);
        }
    }

    /**
     * Helper method untuk membuat arsip semua korong dalam periode
     */
    private function createArsipForAllKorongInPeriode($id_periode, $no_surat)
    {
        try {
            // Ambil semua korong yang ada kuota untuk periode ini
            $korong_list = DB::table('kuota_korong')
                ->join('korong', 'kuota_korong.id_korong', '=', 'korong.id')
                ->where('kuota_korong.id_periode', $id_periode)
                ->select('korong.id')
                ->get();

            $wali_nagari = DB::table('users')->where('role', 'Wali Nagari')->first();

            if (!$wali_nagari) {
                \Log::warning('Wali Nagari not found when creating arsip for all korong');
                return;
            }

            foreach ($korong_list as $korong) {
                $wali_korong = DB::table('users')
                    ->where('role', 'Wali Korong')
                    ->where('id_korong', $korong->id)
                    ->first();

                if ($wali_korong) {
                    // Cek apakah sudah ada arsip untuk korong ini
                    $existingArsip = DB::table('arsip_penetap_bantuan')
                        ->where('id_periode', $id_periode)
                        ->where('id_korong', $korong->id)
                        ->first();

                    if (!$existingArsip) {
                        DB::table('arsip_penetap_bantuan')->insert([
                            'id' => 'ARS' . time() . rand(100, 999),
                            'id_periode' => $id_periode,
                            'id_korong' => $korong->id,
                            'id_wali_nagari' => $wali_nagari->id,
                            'id_wali_korong' => $wali_korong->id,
                            'no_surat' => $no_surat,
                            'created_at' => now(),
                            'updated_at' => now()
                        ]);

                        \Log::info("Created arsip for korong: {$korong->id} in periode: {$id_periode} with no_surat: {$no_surat}");
                    }
                } else {
                    \Log::warning("Wali Korong not found for korong: {$korong->id}");
                }
            }
        } catch (\Exception $e) {
            \Log::error('Failed to create arsip for all korong: ' . $e->getMessage());
            throw $e;
        }
    }
}
