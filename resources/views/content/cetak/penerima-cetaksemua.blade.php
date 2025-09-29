<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penerima Bantuan - Semua Korong</title>
    <link rel="stylesheet" href="{{ asset('template/css/cetak.css') }}">
    <style>
        .page-break {
            page-break-before: always;
        }
        .korong-section {
            margin-bottom: 30px;
        }
        .korong-header {
            background: #f8f9fa;
            padding: 10px;
            border-left: 4px solid #1e3a8a;
            margin-bottom: 15px;
        }
        .summary-table {
            width: 100%;
            margin-bottom: 20px;
        }
        .summary-table td {
            padding: 5px;
            border: 1px solid #ddd;
        }
        .summary-table th {
            background: #e9ecef;
            text-align: center;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Kop Surat -->
        <div class="kop-surat">
            <div class="logo-wrapper">
                <img src="{{ asset('template/images/logos/logo.png') }}" alt="Logo Nagari" class="logo">
            </div>
            <div class="kop-text">
                <h1>Pemerintah Kabupaten Padang Pariaman </h1>
                <h1>Kecamatan Batang Anai</h1>
                <h1>Nagari Sungai Buluah Selatan</h1>
                <div class="alamat">
                    Jl. Raya Padang-Bukittinggi Km.23 Email : Sungaibuluahselatan19@gmail.com<br>
                    Website: Sungaibuluah-selatan.padangpariamankab.co.id Kode Pos: 25586
                </div>
            </div>
        </div>
        <div class="nomor-surat" style="margin: 20px 0; font-size: 12px;">
            <div style="display: flex; gap: 10px;">
                <div style="min-width: 80px;"><strong>Nomor</strong></div>
                <div>:</div>
                <div>{{ $noSurat ?? '-' }}</div>
            </div>
            <div style="display: flex; gap: 10px;">
                <div style="min-width: 80px;"><strong>Lampiran</strong></div>
                <div>:</div>
                <div>3 (Berkas)</div>
            </div>
            <div style="display: flex; gap: 10px;">
                <div style="min-width: 80px;"><strong>Perihal</strong></div>
                <div>:</div>
                <div>Rekomendasi Penerima Bantuan</div>
            </div>
        </div>

        <!-- Header Laporan -->
        <div class="header-laporan">
            <h1>Laporan Hasil Akhir Penerima Bantuan</h1>
            <h2>Rekapitulasi Semua Korong</h2>
            <p>Periode: {{ $periode->nama_periode }} - {{ $periode->bantuan->nama_bantuan }}</p>
        </div>

        <!-- Ringkasan Per Korong -->
        <div class="section-title">Ringkasan Per Korong</div>
        <table class="summary-table">
            <thead>
                <tr>
                    <th style="width: 50px">No</th>
                    <th style="width: 200px">Nama Korong</th>
                    <th style="width: 80px">Kuota</th>
                    <th style="width: 80px">Kandidat</th>
                    <th style="width: 100px">Direkomendasikan</th>
                    <th style="width: 120px">Tidak Direkomendasikan</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($dataPerKorong as $index => $data)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td class="text-left">{{ $data['korong']->nama_korong }}</td>
                        <td class="text-center">{{ $data['kuota'] }}</td>
                        <td class="text-center">{{ $data['hasil']->count() }}</td>
                        <td class="text-center">{{ $data['hasil']->where('status_rekomendasi', 'Direkomendasikan')->count() }}</td>
                        <td class="text-center">{{ $data['hasil']->where('status_rekomendasi', 'Tidak Direkomendasikan')->count() }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        @if (count($dataPerKorong) > 0)
            <!-- Detail Per Korong -->
            @foreach ($dataPerKorong as $index => $data)
                @if ($index > 0)
                    <div class="page-break"></div>
                @endif
                
                <div class="korong-section">
                    <div class="korong-header">
                        <h3>{{ $data['korong']->nama_korong }}</h3>
                        <p>Kuota: {{ $data['kuota'] }} orang | Kandidat: {{ $data['hasil']->count() }} orang</p>
                    </div>

                    <table>
                        <thead>
                            <tr>
                                <th style="width: 50px">Rank</th>
                                <th style="width: 100px">NIK</th>
                                <th style="width: 150px">Nama Penerima</th>
                                <th style="width: 70px">SAW</th>
                                <th style="width: 70px">TOPSIS</th>
                                <th style="width: 70px">MAUT</th>
                                <th style="width: 80px">Gabungan</th>
                                <th style="width: 120px">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data['hasil'] as $item)
                                <tr class="{{ $item->status_rekomendasi == 'Direkomendasikan' ? 'table-success' : '' }}">
                                    <td><strong>{{ $item->ranking }}</strong></td>
                                    <td>{{ $item->kandidatPenerima->warga->nik }}</td>
                                    <td class="text-left">{{ $item->kandidatPenerima->warga->nama }}</td>
                                    <td>{{ number_format($item->nilai_saw, 4) }}</td>
                                    <td>{{ number_format($item->nilai_topsis, 4) }}</td>
                                    <td>{{ number_format($item->nilai_maut, 4) }}</td>
                                    <td><strong>{{ number_format($item->nilai_gabungan, 4) }}</strong></td>
                                    <td class="text-center">
                                        @if ($item->status_rekomendasi == 'Direkomendasikan')
                                            <strong>✓ Direkomendasikan</strong>
                                        @else
                                            Tidak Direkomendasikan
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endforeach

            <!-- Kesimpulan -->
            <div class="section-title">Kesimpulan</div>
            <p style="text-align: justify; font-size: 11px; line-height: 1.5;">
                Berdasarkan hasil perhitungan menggunakan metode gabungan (SAW, TOPSIS, dan MAUT), 
                telah diperoleh ranking penerima bantuan untuk periode <strong>{{ $periode->nama_periode }} - {{ $periode->bantuan->nama_bantuan }}</strong>
                di semua korong. Dari {{ count($dataPerKorong) }} korong yang memiliki kandidat, 
                total <strong>{{ collect($dataPerKorong)->sum(function($item) { return $item['hasil']->count(); }) }} kandidat</strong> 
                telah dinilai dan <strong>{{ collect($dataPerKorong)->sum(function($item) { return $item['hasil']->where('status_rekomendasi', 'Direkomendasikan')->count(); }) }} orang</strong> 
                direkomendasikan untuk menerima bantuan sesuai dengan kuota masing-masing korong.
            </p>

        @else
            <div style="text-align: center; margin: 50px 0; font-size: 14px; color: #666;">
                Tidak ada data hasil penerima bantuan untuk ditampilkan
            </div>
        @endif

        <!-- Footer -->
        <div class="footer">
            <div class="ttd">
                <p>Pj. Wali Nagari</p>
                <div style="margin-top: 10px;">
                    <img src="{{ asset('images/private/users/' . $waliNagari->ttd) }}" alt="TTD Wali Korong" style="height:80px;">
                </div>
                <p><strong>{{ $waliNagari->nama ?? '_____________________' }}</strong></p>
            </div>
        </div>
    </div>  

    <script>
        // Auto print saat halaman dimuat
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>