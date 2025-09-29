<?php

namespace App\Http\Controllers;

use App\Models\Bantuan;
use App\Models\Korong;
use App\Models\KuotaKorong;
use App\Models\Penilaian;
use App\Models\Periode;
use App\Models\PeriodeKriteria;
use App\Models\User;
use App\Notifications\PeriodeStatusNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PeriodeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $periode = Periode::orderBy('created_at', 'desc')->get();

        // Periksa apakah periode memiliki penilaian terkait
        foreach ($periode as $item) {
            // Ambil semua id_periode_kriteria yang terkait dengan periode ini
            $periodeKriteriaIds = PeriodeKriteria::where('id_periode', $item->id)->pluck('id')->toArray();

            // Hitung jumlah penilaian yang terkait dengan periode_kriteria ini
            $item->penilaian_count = 0;
            if (!empty($periodeKriteriaIds)) {
                $item->penilaian_count = Penilaian::whereIn('id_periode_kriteria', $periodeKriteriaIds)->count();
            }
        }

        return view('content.periode.index', compact('periode'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $bantuan = Bantuan::all();
        $korongs = Korong::all();

        if ($bantuan->isEmpty()) {
            return redirect()->route('bantuan-index')->with('success', 'Silahkan Isi Data Bantuan Terlebih Dahulu..');
        }

        return view('content.periode.create', compact('bantuan', 'korongs'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'nama_periode' => 'required|string|max:255',
            'tgl_mulai' => 'required|date',
            'tgl_selesai' => 'required|date|after_or_equal:tgl_mulai',
            'kuota' => 'required|integer|min:1',
            'id_bantuan' => 'required|exists:bantuan,id',
            'kuota_korong' => 'required|array',
            'kuota_korong.*' => 'integer|min:0',
        ]);

        // Validasi total kuota korong tidak melebihi kuota keluarga
        $totalKuotaKorong = array_sum($request->input('kuota_korong', []));
        if ($totalKuotaKorong > $request->input('kuota')) {
            return back()->withInput()->with('error', 'Kuota Korong melebihi Kuota Penerima Bantuan');
        }

        // Generate custom ID untuk periode: per-YYMMDD-NNNN
        $periodeId = DB::transaction(function () {
            $today = now()->format('ymd');  // Format: 250513
            $todayDate = now()->format('Y-m-d');  // Format: 2025-05-13

            // Hitung jumlah periode untuk hari ini (dengan kunci)
            $counter = Periode::lockForUpdate()
                ->whereDate('created_at', $todayDate)
                ->count() + 1;

            // Validasi batas maksimum
            if ($counter > 9999) {
                throw new \Exception('Batas maksimum periode harian tercapai.');
            }

            // Format ID
            return sprintf('per-%s-%04d', $today, $counter);
        });

        // Simpan data periode
        $periode = new Periode();
        $periode->id = $periodeId;
        $periode->nama_periode = $request->input('nama_periode');
        $periode->tgl_mulai = $request->input('tgl_mulai');
        $periode->tgl_selesai = $request->input('tgl_selesai');
        $periode->kuota = $request->input('kuota');
        $periode->status = 'proses';
        $periode->id_bantuan = $request->input('id_bantuan');

        $periode->save();

        // Notifikasi ke Kasi Kesejahteraan bahwa periode baru dibuat
        $this->sendPeriodeNotification($periode, 'dibuat');

        // Simpan data kuota per korong
        $kuotaKorongData = [];
        $today = now()->format('ymd');
        $todayDate = now()->format('Y-m-d');

        // ID untuk semua kuota korong dalam satu transaksi
        DB::transaction(function () use ($request, $periodeId, $today, $todayDate, &$kuotaKorongData) {
            // Hitung jumlah kuota korong untuk hari ini sebagai base counter
            $baseCounter = KuotaKorong::lockForUpdate()
                ->whereDate('created_at', $todayDate)
                ->count();

            $counter = $baseCounter + 1;
            foreach ($request->input('kuota_korong', []) as $korongId => $jumlahKuota) {
                if ($jumlahKuota > 0) {
                    // Validasi batas maksimum
                    if ($counter > 9999) {
                        throw new \Exception('Batas maksimum kuota korong harian tercapai.');
                    }

                    // Generate ID: kuk-YYMMDD-NNNN
                    $kuotaId = sprintf('kuk-%s-%04d', $today, $counter);
                    $kuotaKorongData[] = [
                        'id' => $kuotaId,
                        'id_periode' => $periodeId,
                        'id_korong' => $korongId,
                        'jumlah_kuota' => $jumlahKuota,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                    $counter++;
                }
            }
        });

        // Insert semua data kuota korong sekaligus
        if (!empty($kuotaKorongData)) {
            DB::table('kuota_korong')->insert($kuotaKorongData);
        }

        // Redirect back to the index page with a success message
        return redirect()->route('periode-index')->with('success', 'Data Periode Berhasil Ditambah!');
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
    public function edit($id)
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
            return redirect()->route('periode-index')->with('error', 'Periode tidak dapat diedit karena sudah memiliki penilaian!');
        }

        $bantuan = Bantuan::all();
        $korongs = Korong::all();

        // Get kuota korong data for this periode
        $kuotaKorongs = collect(DB::table('kuota_korong')
            ->where('id_periode', $id)
            ->get());

        return view('content.periode.edit', compact('periode', 'bantuan', 'korongs', 'kuotaKorongs'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // Periksa apakah periode memiliki penilaian terkait
        $periodeKriteriaIds = PeriodeKriteria::where('id_periode', $id)->pluck('id')->toArray();
        $hasPenilaian = false;

        if (!empty($periodeKriteriaIds)) {
            $penilaianCount = Penilaian::whereIn('id_periode_kriteria', $periodeKriteriaIds)->count();
            $hasPenilaian = ($penilaianCount > 0);
        }

        if ($hasPenilaian) {
            return redirect()->route('periode-index')->with('error', 'Periode tidak dapat diubah karena sudah memiliki penilaian!');
        }

        // Validasi input
        $request->validate([
            'nama_periode' => 'required|string|max:255',
            'tgl_mulai' => 'required|date',
            'tgl_selesai' => 'required|date|after_or_equal:tgl_mulai',
            'kuota' => 'required|integer|min:1',
            'id_bantuan' => 'required|exists:bantuan,id',
            'kuota_korong' => 'required|array',
            'kuota_korong.*' => 'integer|min:0',
        ]);

        // Validasi total kuota korong tidak melebihi kuota keluarga
        $totalKuotaKorong = array_sum($request->input('kuota_korong', []));
        if ($totalKuotaKorong > $request->input('kuota')) {
            return back()->withInput()->with('error', 'Total kuota korong tidak boleh melebihi kuota penerima bantuan');
        }

        // Gunakan transaksi untuk memastikan konsistensi data
        return DB::transaction(function () use ($request, $id) {
            // Update data periode
            $periode = Periode::findOrFail($id);
            $periode->nama_periode = $request->input('nama_periode');
            $periode->tgl_mulai = $request->input('tgl_mulai');
            $periode->tgl_selesai = $request->input('tgl_selesai');
            $periode->kuota = $request->input('kuota');
            $periode->id_bantuan = $request->input('id_bantuan');
            $status = $request->input('status');
            $periode->status = $status;
            $periode->save();

            // Hapus semua kuota korong yang ada untuk periode ini
            KuotaKorong::where('id_periode', $id)->delete();

            // Generate kuota korong baru dengan format yang konsisten dengan store()
            $kuotaKorongData = [];
            $today = now()->format('ymd');  // Format: 250813
            $todayDate = now()->format('Y-m-d');  // Format: 2025-08-13

            // Hitung jumlah kuota korong untuk hari ini sebagai base counter (dengan lock)
            $baseCounter = KuotaKorong::lockForUpdate()
                ->whereDate('created_at', $todayDate)
                ->count();

            $counter = $baseCounter + 1;

            foreach ($request->input('kuota_korong', []) as $korongId => $jumlahKuota) {
                if ($jumlahKuota > 0) {
                    // Validasi batas maksimum
                    if ($counter > 9999) {
                        throw new \Exception('Batas maksimum kuota korong harian tercapai.');
                    }

                    // Generate ID dengan format yang sama seperti store(): kuk-YYMMDD-NNNN
                    $kuotaId = sprintf('kuk-%s-%04d', $today, $counter);

                    $kuotaKorongData[] = [
                        'id' => $kuotaId,
                        'id_periode' => $periode->id,
                        'id_korong' => $korongId,
                        'jumlah_kuota' => $jumlahKuota,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                    $counter++;
                }
            }

            // Insert semua data kuota korong sekaligus jika ada data
            if (!empty($kuotaKorongData)) {
                DB::table('kuota_korong')->insert($kuotaKorongData);
            }

            return redirect()->route('periode-index')->with('success', 'Data Periode Berhasil Diupdate!');
        });
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // Periksa apakah periode memiliki penilaian terkait
        $periodeKriteriaIds = PeriodeKriteria::where('id_periode', $id)->pluck('id')->toArray();
        $hasPenilaian = false;

        if (!empty($periodeKriteriaIds)) {
            $penilaianCount = Penilaian::whereIn('id_periode_kriteria', $periodeKriteriaIds)->count();
            $hasPenilaian = ($penilaianCount > 0);
        }

        if ($hasPenilaian) {
            return redirect()->route('periode-index')->with('error', 'Periode tidak dapat dihapus karena sudah memiliki penilaian!');
        }

        $periode = Periode::findOrFail($id);
        $periode->delete();

        return redirect()->route('periode-index')->with('success', 'Data Periode Berhasil Dihapus!');
    }

    public function sendPeriodeNotification($periode, $status)
    {
        // Buat notifikasi awal
        $notification = new PeriodeStatusNotification($periode, $status);

        // Dapatkan role tujuan dari notifikasi
        $roleTarget = $notification->toDatabase(auth()->user())['role'];

        // Ambil semua user dengan role yang cocok
        $users = User::whereIn('role', $roleTarget)->get();

        foreach ($users as $user) {
            // Kirim notifikasi yang dibuat ulang agar $notifiable sesuai
            $user->notify(new PeriodeStatusNotification($periode, $status));
        }
    }
}
