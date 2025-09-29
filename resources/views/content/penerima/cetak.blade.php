<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penerima Bantuan - {{ $korong->nama_korong }}</title>
    <link rel="stylesheet" href="{{ asset('template/css/cetak.css') }}">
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

        <!-- Header Laporan -->
        <div class="header-laporan">
            <h1>Laporan Hasil Akhir Penerima Bantuan</h1>
            <h2>Sistem Pendukung Keputusan Metode Gabungan</h2>
            
        </div>
        <div class="nomor-surat" style="margin: 20px 0; font-size: 12px;">
            <div style="display: flex; gap: 10px;">
                <div style="min-width: 80px;"><strong>Nomor</strong></div>
                <div>:</div>
                <div>{{ $arsipPenetap->no_surat }}</div>
            </div>
            <div style="display: flex; gap: 10px;">
                <div style="min-width: 80px;"><strong>Lampiran</strong></div>
                <div>:</div>
                <div>3 (Berkas)</div>
            </div>
            <div style="display: flex; gap: 10px;">
                <div style="min-width: 80px;"><strong>Perihal</strong></div>
                <div>:</div>
                <div>Rekomendasi Penerima Bantuan Korong {{ $korong->nama_korong }}</div>
            </div>
        </div>

        @if (count($hasilPenerima) > 0)
            <!-- Hasil Perhitungan Akhir -->

            <div class="rumus">
                <strong>Metode Gabungan:</strong><br>
                Nilai Gabungan = (Nilai SAW + Nilai TOPSIS + Nilai MAUT) / 3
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
                    @foreach ($hasilPenerima as $item)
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

            <!-- Keterangan -->
            <div class="keterangan">
                <strong>Keterangan:</strong>
                <ul>
                    <li>Metode SAW: Simple Additive Weighting</li>
                    <li>Metode TOPSIS: Technique for Order of Preference by Similarity to Ideal Solution</li>
                    <li>Metode MAUT: Multi-Attribute Utility Theory</li>
                    <li>Nilai Gabungan adalah rata-rata dari ketiga metode</li>
                    <li>Ranking berdasarkan nilai gabungan tertinggi</li>
                    <li>Status "Direkomendasikan" diberikan kepada {{ min($kuotaKorong, count($hasilPenerima)) }}
                        kandidat teratas sesuai kuota korong</li>
                </ul>
            </div>

            <!-- Kesimpulan -->
            <div class="section-title">Kesimpulan</div>
            <p style="text-align: justify; font-size: 11px; line-height: 1.5;">
                Berdasarkan hasil perhitungan menggunakan metode gabungan (SAW, TOPSIS, dan MAUT),
                telah diperoleh ranking penerima bantuan untuk periode <strong>{{ $periode->nama_periode }} - {{ $periode->bantuan->nama_bantuan }}</strong>
                di Korong <strong>{{ $korong->nama_korong }}</strong>.
                Dari {{ count($hasilPenerima) }} kandidat yang dinilai,
                <strong>{{ $hasilPenerima->where('status_rekomendasi', 'Direkomendasikan')->count() }} orang</strong>
                direkomendasikan untuk menerima bantuan sesuai dengan kuota yang ditetapkan.
                @if ($hasilPenerima->count() > 0)
                    Kandidat dengan nilai gabungan tertinggi adalah
                    <strong>{{ $hasilPenerima->first()->kandidatPenerima->warga->nama }}</strong>
                    dengan nilai <strong>{{ number_format($hasilPenerima->first()->nilai_gabungan, 4) }}</strong>.
                @endif
            </p>
        @else
            <div style="text-align: center; margin: 50px 0; font-size: 14px; color: #666;">
                Tidak ada data hasil penerima bantuan untuk ditampilkan
            </div>
        @endif

        <!-- Footer -->
        <div class="footer">
            <div class="ttd">
                <p>Mengetahui,</p>
                <p><strong>Wali Nagari</strong></p>
                <div style="margin-top: 10px;">
                    <img src="{{ asset('images/private/users/' . $arsipPenetap->waliNagari->ttd) }}" alt="TTD Wali Nagari" style="height:80px;">
                </div>
                <p><strong>{{ $arsipPenetap->waliNagari->nama ?? '_____________________' }}</strong></p>
                <p>NIP. {{ $arsipPenetap->waliNagari->nip ?? '___________________' }}</p>
            </div>
            <div class="ttd">
                <p>Padang Pariaman, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
                <p><strong>Wali Korong {{ $korong->nama }}</strong></p>
                <div style="margin-top: 10px;">
                    <img src="{{ asset('images/private/users/' . $arsipPenetap->waliKorong->ttd) }}" alt="TTD Wali Korong" style="height:80px;">
                </div>
                <p><strong>{{ $arsipPenetap->waliKorong->nama ?? '_____________________' }}</strong></p>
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
