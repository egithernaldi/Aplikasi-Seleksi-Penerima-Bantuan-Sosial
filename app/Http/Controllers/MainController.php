<?php

namespace App\Http\Controllers;

use App\Models\Warga;
use App\Models\Korong;
use App\Models\Periode;
use App\Models\Bantuan;
use App\Models\Kandidat;
use App\Models\PenerimaBantuan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class MainController extends Controller
{
    public function index()
    {
        // Statistik utama
        $totalWarga = DB::table('warga')->count();
        $totalKorong = DB::table('korong')->count();
        $totalBantuan = DB::table('bantuan')->count();
        $periodeAktif = DB::table('periode')->where('status', 'Aktif')->count();
        
        // Data untuk chart penerima bantuan per korong
        $penerima_per_korong = DB::table('penerima_bantuan')
            ->join('kandidat_penerima', 'penerima_bantuan.id_kandidat', '=', 'kandidat_penerima.id')
            ->join('warga', 'kandidat_penerima.nik', '=', 'warga.nik')
            ->join('korong', 'warga.id_korong', '=', 'korong.id')
            ->select('korong.nama_korong', DB::raw('COUNT(*) as total'))
            ->groupBy('korong.id', 'korong.nama_korong')
            ->get();

        // Data bantuan terbaru
        $bantuan_terbaru = DB::table('periode')
            ->join('bantuan', 'periode.id_bantuan', '=', 'bantuan.id')
            ->select('periode.*', 'bantuan.nama_bantuan', 'bantuan.besar_bantuan', 'bantuan.satuan')
            ->orderBy('periode.created_at', 'desc')
            ->limit(5)
            ->get();

        // Top 5 penerima bantuan berdasarkan nilai gabungan
        $top_penerima = DB::table('penerima_bantuan')
            ->join('kandidat_penerima', 'penerima_bantuan.id_kandidat', '=', 'kandidat_penerima.id')
            ->join('warga', 'kandidat_penerima.nik', '=', 'warga.nik')
            ->join('korong', 'warga.id_korong', '=', 'korong.id')
            ->select('warga.nama', 'warga.nik', 'korong.nama_korong', 'penerima_bantuan.nilai_gabungan', 'penerima_bantuan.ranking')
            ->orderBy('penerima_bantuan.nilai_gabungan', 'desc')
            ->limit(5)
            ->get();

        // Distribusi status periode
        $status_periode = DB::table('periode')
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->get();

        // Rata-rata nilai per metode
        $rata_nilai = DB::table('penerima_bantuan')
            ->select(
                DB::raw('AVG(nilai_saw) as avg_saw'),
                DB::raw('AVG(nilai_topsis) as avg_topsis'),
                DB::raw('AVG(nilai_maut) as avg_maut'),
                DB::raw('AVG(nilai_gabungan) as avg_gabungan')
            )
            ->first();

        // Tren penerima bantuan bulanan (6 bulan terakhir)
        $tren_penerima = DB::table('penerima_bantuan')
            ->join('kandidat_penerima', 'penerima_bantuan.id_kandidat', '=', 'kandidat_penerima.id')
            ->select(
                DB::raw('MONTH(penerima_bantuan.created_at) as bulan'),
                DB::raw('YEAR(penerima_bantuan.created_at) as tahun'),
                DB::raw('COUNT(*) as total')
            )
            ->where('penerima_bantuan.created_at', '>=', now()->subMonths(6))
            ->groupBy('tahun', 'bulan')
            ->orderBy('tahun', 'asc')
            ->orderBy('bulan', 'asc')
            ->get();

        // Data untuk user yang login
        $user = Auth::user();
        $user_role = $user->role;
        $user_korong = null;
        
        if ($user->id_korong) {
            $user_korong = DB::table('korong')->where('id', $user->id_korong)->first();
        }

        // Jika user adalah Wali Korong, tampilkan data spesifik korongnya
        $korong_stats = null;
        if ($user_role === 'Wali Korong' && $user->id_korong) {
            $korong_stats = [
                'total_warga' => DB::table('warga')->where('id_korong', $user->id_korong)->count(),
                'total_kandidat' => DB::table('kandidat_penerima')
                    ->join('warga', 'kandidat_penerima.nik', '=', 'warga.nik')
                    ->where('warga.id_korong', $user->id_korong)
                    ->count(),
                'total_penerima' => DB::table('penerima_bantuan')
                    ->join('kandidat_penerima', 'penerima_bantuan.id_kandidat', '=', 'kandidat_penerima.id')
                    ->join('warga', 'kandidat_penerima.nik', '=', 'warga.nik')
                    ->where('warga.id_korong', $user->id_korong)
                    ->count()
            ];
        }

        return view('content.dashboard', compact(
            'totalWarga',
            'totalKorong', 
            'totalBantuan',
            'periodeAktif',
            'penerima_per_korong',
            'bantuan_terbaru',
            'top_penerima',
            'status_periode',
            'rata_nilai',
            'tren_penerima',
            'user',
            'user_role',
            'user_korong',
            'korong_stats'
        ));
    }

    public function getChartData(Request $request)
    {
        $type = $request->get('type');
        
        switch ($type) {
            case 'penerima_korong':
                $data = DB::table('penerima_bantuan')
                    ->join('kandidat_penerima', 'penerima_bantuan.id_kandidat', '=', 'kandidat_penerima.id')
                    ->join('warga', 'kandidat_penerima.nik', '=', 'warga.nik')
                    ->join('korong', 'warga.id_korong', '=', 'korong.id')
                    ->select('korong.nama_korong as label', DB::raw('COUNT(*) as value'))
                    ->groupBy('korong.id', 'korong.nama_korong')
                    ->get();
                break;
                
            case 'tren_bulanan':
                $data = DB::table('penerima_bantuan')
                    ->select(
                        DB::raw('MONTH(created_at) as bulan'),
                        DB::raw('YEAR(created_at) as tahun'),
                        DB::raw('COUNT(*) as total')
                    )
                    ->where('created_at', '>=', now()->subMonths(6))
                    ->groupBy('tahun', 'bulan')
                    ->orderBy('tahun', 'asc')
                    ->orderBy('bulan', 'asc')
                    ->get();
                break;
                
            default:
                $data = [];
        }
        
        return response()->json($data);
    }
    
}