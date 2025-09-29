<?php

namespace App\Http\Controllers;

use App\Models\ArsipPenetapBantuan;
use App\Models\Kandidat;
use App\Models\Korong;
use App\Models\KuotaKorong;
use App\Models\PenerimaBantuan;
use App\Models\Penilaian;
use App\Models\Periode;
use App\Models\PeriodeKriteria;
use App\Models\User;
use App\Models\Warga;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KandidatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $periode = Periode::with('bantuan')->orderByDesc('created_at')->get();
        if ($periode->isEmpty()) {
            return redirect()->route('periode-index')->with('error', 'Silakan Isi Data Periode Terlebih Dahulu.');
        }

        // Ambil semua kandidat yang sudah ada untuk setiap periode
        $kandidat = Kandidat::with(['warga', 'periode'])->whereIn('id_periode', $periode->pluck('id'))->get();

        // Buat array untuk menyimpan periode yang sudah memiliki kandidat
        $periodeWithKandidats = [];
        foreach ($periode as $item) {
            $hasKandidats = $kandidat->where('id_periode', $item->id)->count() > 0;
            $periodeWithKandidats[$item->id] = $hasKandidats;
        }
        // Ambil id_korong dari user yang sedang login (jika ada)
        $user = auth()->user();
        $idKorong = null;
        if ($user && $user->role === 'Wali Korong') {
            $idKorong = $user->id_korong;
        }

        return view('content.kandidat.index', compact('kandidat', 'periode', 'periodeWithKandidats', 'idKorong'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function detail(string $id)
    {
        $periode = Periode::with('bantuan')->findOrFail($id);
        $id_korong = request()->input('id_korong');

        // Jika user adalah Wali Korong, hanya tampilkan korong miliknya
        if (auth()->user()->role == 'Wali Korong') {
            $korongs = Korong::where('id', auth()->user()->id_korong)->get();
            // Paksa filter id_korong ke milik user, tidak boleh pilih lain
            $id_korong = auth()->user()->id_korong;
        } else {
            $korongs = Korong::all();
        }

        // Query untuk kandidat
        $query = Kandidat::with('warga.korong')->where('id_periode', $id);
        if ($id_korong) {
            $query->whereHas('warga', function ($q) use ($id_korong) {
                $q->where('id_korong', $id_korong);
            });
        }
        $kandidat = $query->get();

        // Ambil riwayat penerima bantuan untuk setiap kandidat
        $riwayatData = [];

        foreach ($kandidat as $item) {
            $riwayatGabungan = collect();

            // Ambil riwayat penerima bantuan untuk kandidat utama (diri sendiri)
            $riwayat = PenerimaBantuan::with([
                'kandidatPenerima.periode.bantuan',
                'kandidatPenerima.periode',
                'kandidatPenerima.warga'
            ])
                ->whereHas('kandidatPenerima', function ($q) use ($item) {
                    $q->where('nik', $item->nik);
                })
                ->orderBy('created_at', 'desc')
                ->get();

            $riwayatGabungan = $riwayatGabungan->merge($riwayat);

            // Ambil juga data anggota keluarga
            if ($item->warga && $item->warga->no_kk) {
                $anggotaKeluarga = \App\Models\Warga::where('no_kk', $item->warga->no_kk)
                    ->where('nik', '!=', $item->nik)
                    ->get();

                foreach ($anggotaKeluarga as $anggota) {
                    $riwayatAnggota = PenerimaBantuan::with([
                        'kandidatPenerima.periode.bantuan',
                        'kandidatPenerima.periode',
                        'kandidatPenerima.warga'
                    ])
                        ->whereHas('kandidatPenerima', function ($q) use ($anggota) {
                            $q->where('nik', $anggota->nik);
                        })
                        ->orderBy('created_at', 'desc')
                        ->get();

                    $riwayatGabungan = $riwayatGabungan->merge($riwayatAnggota);
                }
            }

            // Simpan gabungan riwayat ke array
            $riwayatData[$item->nik] = $riwayatGabungan->sortByDesc('created_at')->values();
        }

        // Cek apakah semua kandidat sudah diterima Proses atau Tolak
        $allProcessed = $kandidat->count() > 0 && $kandidat->every(function ($item) {
            return in_array($item->status, [0, 2]);
        });

        return view('content.kandidat.detail', compact('periode', 'kandidat', 'korongs', 'id_korong', 'allProcessed', 'riwayatData'));
    }

    public function status(Request $request)
    {
        try {
            $statusData = $request->input('kandidat_status', []);
            $id_periode = $request->input('id_periode');

            foreach ($statusData as $nik => $status) {
                if (!empty($status)) {
                    $statusValue = ($status === 'iya') ? 2 : 0;

                    Kandidat::where('nik', $nik)
                        ->where('id_periode', $id_periode)  // update yg sesuai periode
                        ->update(['status' => $statusValue]);
                }
            }

            // Ambil satu kandidat di periode ini saja
            $nikContoh = array_key_first($statusData);
            
            // Cek apakah ada data status yang diproses
            if (!$nikContoh) {
                return redirect()->back()->with('error', 'Tidak ada data status yang diproses');
            }
            
            $kandidatContoh = Kandidat::with('warga.korong')
                ->where('nik', $nikContoh)
                ->where('id_periode', $id_periode)  // ← penting
                ->first();

            if ($kandidatContoh) {
                $id_korong = $kandidatContoh->warga->id_korong;

                $kandidatKorong = Kandidat::where('id_periode', $id_periode)
                    ->whereHas('warga', function ($q) use ($id_korong) {
                        $q->where('id_korong', $id_korong);
                    })
                    ->get();

                $semuaSelesai = $kandidatKorong->count() > 0 && $kandidatKorong->every(function ($item) {
                    return in_array($item->status, [0, 2]);
                });

                // Update arsip_penetap_bantuan dengan id_wali_nagari
                $userId = auth()->user()->id;

                $arsip = ArsipPenetapBantuan::where('id_periode', $id_periode)
                    ->where('id_korong', $id_korong)
                    ->first();

                if ($arsip) {
                    $arsip->id_wali_nagari = $userId;
                    $arsip->updated_at = now();
                    $arsip->save();
                }

                if ($semuaSelesai) {
                    $periode = Periode::find($id_periode);

                    // Notifikasi ke Wali Korong
                    $waliKorong = User::where('role', 'Wali Korong')
                        ->where('id_korong', $id_korong)
                        ->first();

                    if ($waliKorong && $periode) {
                        $waliKorong->notify(new \App\Notifications\PeriodeStatusNotification(
                            $periode,
                            'disetujui_nagari',
                            auth()->user()
                        ));
                    }

                    // Kirim juga ke role lain
                    $rolesTambahan = ['Sekretaris Nagari'];
                    $usersTambahan = User::whereIn('role', $rolesTambahan)->get();

                    foreach ($usersTambahan as $userTambahan) {
                        $userTambahan->notify(new \App\Notifications\PeriodeStatusNotification(
                            $periode,
                            'disetujui_nagari',
                            auth()->user()
                        ));
                    }
                }
            }

            return redirect()->back()->with('success', 'Status kandidat berhasil diperbarui');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal memperbarui status kandidat');
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'periode_id' => 'required|exists:periode,id',
            'selected_warga' => 'required|array',
        ]);

        $periodeId = $request->periode_id;
        $selectedWarga = $request->selected_warga;

        // Cek status periode
        $periode = Periode::findOrFail($periodeId);
        if ($periode->status == 'batal') {
            return redirect()->back()->with('error_script', 'alert("Periode ini telah dibatalkan");');
        }

        // Ambil semua kandidat yang sudah ada untuk periode ini
        $existingKandidats = Kandidat::where('id_periode', $periodeId)->get();
        $existingWargaIds = $existingKandidats->pluck('nik')->toArray();

        // Filter per korong: hanya hapus kandidat dari korong yang sama dengan user yang sedang login
        $userKorongId = auth()->user()->id_korong ?? null;

        // Ambil semua kandidat yang sudah ada untuk periode ini dan korong user
        $existingKandidatsPerKorong = Kandidat::where('id_periode', $periodeId)
            ->whereHas('warga', function ($query) use ($userKorongId) {
                $query->where('id_korong', $userKorongId);
            })
            ->get();

        $existingWargaIdsPerKorong = $existingKandidatsPerKorong->pluck('nik')->toArray();

        // Identifikasi warga yang perlu dihapus (hanya dari korong user)
        $wargaToDelete = array_diff($existingWargaIdsPerKorong, $selectedWarga);

        // Hapus kandidat yang tidak dipilih lagi (hanya dari korong user)
        if (!empty($wargaToDelete)) {
            Kandidat::where('id_periode', $periodeId)
                ->whereIn('nik', $wargaToDelete)
                ->whereHas('warga', function ($query) use ($userKorongId) {
                    $query->where('id_korong', $userKorongId);
                })
                ->delete();
        }

        // Variable untuk tracking apakah ada kandidat baru yang disimpan
        $hasNewCandidates = false;

        // Simpan kandidat baru
        foreach ($selectedWarga as $wargaId) {
            $exists = Kandidat::where('nik', $wargaId)
                ->where('id_periode', $periodeId)
                ->exists();

            if (!$exists) {
                // Generate custom ID: kan-YYMMDD-NNNN

                $customId = DB::transaction(function () {
                    $today = now()->format('ymd');  // Format: 250513
                    $todayDate = now()->format('Y-m-d');  // Format: 2025-05-13

                    // Hitung jumlah kandidat untuk hari ini (dengan kunci)
                    $lastId = Kandidat::lockForUpdate()
                        ->whereDate('created_at', $todayDate)
                        ->max('id');

                    $counter = 1;
                    if ($lastId) {
                        $lastNumber = (int) substr($lastId, -4);  // ambil 4 digit terakhir
                        $counter = $lastNumber + 1;
                    }

                    $customId = sprintf('kan-%s-%04d', $today, $counter);
                    return $customId; // <-- return agar $customId di luar closure terisi
                });

                Kandidat::create([
                    'id' => $customId,
                    'nik' => $wargaId,
                    'id_periode' => $periodeId,
                    'status' => 1,
                ]);

                // Set flag bahwa ada kandidat baru
                $hasNewCandidates = true;
            }
        }

        // Kirim notifikasi hanya sekali jika ada kandidat baru yang disimpan
        if ($hasNewCandidates) {
            $status = 'kandidat_diajukan';
            $notification = new \App\Notifications\PeriodeStatusNotification($periode, $status, auth()->user());

            $roleTarget = $notification->toDatabase(null)['role'];  // notifiable = null karena kita hanya perlu cek role target
            $users = User::wherein('role', $roleTarget)->get();

            foreach ($users as $user) {
                $user->notify($notification);
            }
        }

        // Simpan ke tabel arsip_penetap_bantuan
        $userId = auth()->user()->id;

        // Cek apakah sudah ada record untuk periode dan korong ini
        $existingArsip = DB::table('arsip_penetap_bantuan')
            ->where('id_periode', $periodeId)
            ->where('id_korong', $userKorongId)
            ->first();

        if (!$existingArsip) {
            // Generate custom ID untuk arsip: ars-YYMMDD-NNNN
            $arsipId = DB::transaction(function () {
                $today = now()->format('ymd');  // Format: 250721
                $todayDate = now()->format('Y-m-d');  // Format: 2025-07-21

                // Hitung jumlah arsip untuk hari ini
                $lastId = DB::table('arsip_penetap_bantuan')
                    ->whereDate('created_at', $todayDate)
                    ->max('id');

                $counter = 1;
                if ($lastId) {
                    $lastNumber = (int) substr($lastId, -4);  // ambil 4 digit terakhir
                    $counter = $lastNumber + 1;
                }

                $arsipId = sprintf('ars-%s-%04d', $today, $counter);
                return $arsipId;
            });

            DB::table('arsip_penetap_bantuan')->insert([
                'id' => $arsipId,
                'id_periode' => $periodeId,
                'id_korong' => $userKorongId,
                'id_wali_nagari' => null,  // Kosongkan dulu sesuai permintaan
                'id_wali_korong' => $userId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } else {
            // Update existing record jika perlu
            DB::table('arsip_penetap_bantuan')
                ->where('id_periode', $periodeId)
                ->where('id_korong', $userKorongId)
                ->update([
                    'id_wali_korong' => $userId,
                    'updated_at' => now(),
                ]);
        }

        // Kembalikan redirect dengan script alert
        return redirect()->back()->with('success', 'Data Kandidat Penerima Bantuan Berhasil Diperbarui!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $periode = Periode::findOrFail($id);

        // Redirect jika status periode adalah 'batal'
        if ($periode->status == 'batal') {
            return redirect()
                ->route('kandidat-index')
                ->with('error', 'Periode ini telah dibatalkan.');
        }

        $user = auth()->user();
        $userKorongId = $user->role === 'Wali Korong' ? $user->id_korong : null;

        // Ambil kandidat di periode ini
        $kandidatQuery = Kandidat::where('id_periode', $id);

        // Ambil array kandidat
        $kandidatList = $kandidatQuery->get();

        // Filter kandidat sesuai korong jika Wali Korong
        if ($userKorongId) {
            $kandidatList = $kandidatList->filter(function ($kandidat) use ($userKorongId) {
                // Pastikan relasi warga ada dan id_korong tersedia
                return $kandidat->warga && $kandidat->warga->id_korong == $userKorongId;
            });
        }

        $kandidatIds = $kandidatList->pluck('id')->toArray();

        // Cek apakah sudah ada penilaian untuk kandidat di periode dan korong ini
        $sudahAdaPenilaian = false;
        if (!empty($kandidatIds)) {
            $sudahAdaPenilaian = Penilaian::whereIn('id_kandidat', $kandidatIds)->exists();
        }

        if ($sudahAdaPenilaian) {
            return redirect()
                ->route('kandidat-index')
                ->with('error', 'Kandidat di periode dan korong ini sudah memiliki penilaian.');
        }

        // Ambil kriteria khusus periode beserta bobot dan urutannya
        $periodeKriteria = PeriodeKriteria::with(['kriteria.subkriteria'])
            ->where('id_periode', $id)
            ->orderBy('kode_kriteria', 'ASC')
            ->get();

        // Filter warga berdasarkan role user dan status 'ada'
        $wargaQuery = Warga::with('korong')->where('status', 'perwakilan');
        if ($user->role === 'Wali Korong') {
            $wargaQuery->where('id_korong', $userKorongId);
        }

        $warga = $wargaQuery->get();
        $kandidatNiks = Kandidat::where('id_periode', $id)->pluck('nik')->toArray();

        // Retrieve quota data for each korong in this period
        $kuotaKorongsQuery = KuotaKorong::with('korong')->where('id_periode', $id);

        if ($user->role === 'Wali Korong') {
            $kuotaKorongsQuery->where('id_korong', $userKorongId);
        }

        $kuotaKorongs = $kuotaKorongsQuery->get();

        return view('content.kandidat.create', [
            'periode' => $periode,
            'warga' => $warga,
            'kandidatIds' => $kandidatNiks,
            'kuotaKorongs' => $kuotaKorongs,
            'periodeKriteria' => $periodeKriteria
        ]);
    }
}
