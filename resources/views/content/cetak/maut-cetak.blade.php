<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Hasil Perhitungan MAUT</title>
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
        <div class="nomor-surat" style="margin: 20px 0; font-size: 12px;">
            <div style="display: flex; gap: 10px;">
                <div style="min-width: 80px;"><strong>Lampiran</strong></div>
                <div>:</div>
                <div>3</div>
            </div>
            <div style="display: flex; gap: 10px;">
                <div style="min-width: 80px;"><strong>Nomor</strong></div>
                <div>:</div>
                <div>{{ $arsipPenetap->no_surat ?? '-' }}</div>
            </div>
            <div style="display: flex; gap: 10px;">
                <div style="min-width: 80px;"><strong>Perihal</strong></div>
                <div>:</div>
                <div>Rekomendasi Penerima Bantuan</div>
            </div>
        </div>

        <!-- Header Laporan -->
        <div class="header-laporan">
            <h1>Laporan Hasil Perhitungan</h1>
            <h2>Multi Attribute Utility Theory (MAUT)</h2>
            <p>Sistem Pendukung Keputusan Penerima Bantuan</p>
        </div>

        <!-- Info Laporan -->
        <div class="info-laporan">
            <table>
                <tr>
                    <td>Periode</td>
                    <td>:</td>
                    <td>{{ $periode->nama_periode ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Korong</td>
                    <td>:</td>
                    <td>{{ $korong ? $korong->nama_korong : 'Semua Korong' }}</td>
                </tr>
                <tr>
                    <td>Jumlah Kandidat</td>
                    <td>:</td>
                    <td>{{ count($kandidat) }} orang</td>
                </tr>
                <tr>
                    <td>Tanggal Cetak</td>
                    <td>:</td>
                    <td>{{ \Carbon\Carbon::now()->translatedFormat('d F Y, H:i') }} WIB</td>
                </tr>
            </table>
        </div>

        @if (count($kandidat) > 0)
            <!-- Bobot Kriteria -->
            <div class="section-title">Bobot Kriteria</div>
        

            <!-- Matriks Keputusan Awal -->
            <div class="section-title">Matriks Keputusan Awal</div>
            
            <table>
                <thead>
                    <tr>
                        <th rowspan="2" style="width: 40px">No</th>
                        <th rowspan="2" style="width: 100px">NIK</th>
                        <th rowspan="2" style="width: 150px">Nama Penerima</th>
                        <th colspan="{{ count($kriteria) }}">Kriteria</th>
                    </tr>
                    <tr>
                        @foreach ($kriteria as $item)
                            <th style="width: 60px">{{ $item->nama_kriteria }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach ($kandidat as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->warga->nik }}</td>
                            <td class="text-left">{{ $item->warga->nama }}</td>
                            @foreach ($kriteria as $key => $kr)
                                <td>
                                    @if (isset($item->penilaian[$key]))
                                        @foreach ($kr->subkriteria as $sk)
                                            @if ($sk->id == $item->penilaian[$key]->id_subkriteria)
                                                {{ $sk->nilai }}
                                            @endif
                                        @endforeach
                                    @else
                                        -
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- Keterangan Kriteria -->
            <div class="keterangan">
                <strong>Keterangan Kriteria:</strong>
                <ul>
                    @foreach ($kriteria as $kr)
                        <li>
                            <strong>{{ $kr->nama_kriteria }} - {{ $kr->nama_kriteria }}</strong> - 
                            @if ($kr->jenis == 'benefit')
                                Semakin Besar Semakin Diprioritaskan (Benefit)
                            @else
                                Semakin Kecil Semakin Diprioritaskan (Cost)
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>

            <!-- Matriks Normalisasi -->
            <div class="section-title">Matriks Normalisasi</div>
            
            <div class="rumus">
                <strong>Rumus Normalisasi MAUT:</strong><br>
                - Kriteria Benefit: r<sub>ij</sub> = (x<sub>ij</sub> - min(x<sub>j</sub>)) / (max(x<sub>j</sub>) - min(x<sub>j</sub>))<br>
                - Kriteria Cost: r<sub>ij</sub> = (max(x<sub>j</sub>) - x<sub>ij</sub>) / (max(x<sub>j</sub>) - min(x<sub>j</sub>))
            </div>

            <table>
                <thead>
                    <tr>
                        <th rowspan="2" style="width: 40px">No</th>
                        <th rowspan="2" style="width: 100px">NIK</th>
                        <th rowspan="2" style="width: 150px">Nama Penerima</th>
                        <th colspan="{{ count($kriteria) }}">Kriteria</th>
                    </tr>
                    <tr>
                        @foreach ($kriteria as $item)
                            <th style="width: 60px">{{ $item->kode_kriteria }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach ($kandidat as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->warga->nik }}</td>
                            <td class="text-left">{{ $item->warga->nama }}</td>
                            @foreach ($kriteria as $kr)
                                <td>
                                    @if (isset($matriksNormalisasi[$item->id][$kr->id]))
                                        {{ number_format($matriksNormalisasi[$item->id][$kr->id], 4) }}
                                    @else
                                        -
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr style="background-color: #e9ecef;">
                        <td colspan="3" class="text-right"><strong>Bobot Ternormalisasi (W)</strong></td>
                        @foreach ($kriteria as $kr)
                            <td><strong>{{ number_format($normalizedWeights[$kr->id] ?? 0, 4) }}</strong></td>
                        @endforeach
                    </tr>
                </tfoot>
            </table>

            <!-- Matriks Utility -->
            <div class="section-title">Matriks Utility</div>
            
            <div class="rumus">
                <strong>Keterangan:</strong><br>
                Dalam implementasi MAUT sederhana, nilai utility sama dengan nilai normalisasi<br>
                u<sub>ij</sub> = r<sub>ij</sub>
            </div>

            <table>
                <thead>
                    <tr>
                        <th rowspan="2" style="width: 40px">No</th>
                        <th rowspan="2" style="width: 100px">NIK</th>
                        <th rowspan="2" style="width: 150px">Nama Penerima</th>
                        <th colspan="{{ count($kriteria) }}">Kriteria</th>
                    </tr>
                    <tr>
                        @foreach ($kriteria as $item)
                            <th style="width: 60px">{{ $item->kode_kriteria }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach ($kandidat as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->warga->nik }}</td>
                            <td class="text-left">{{ $item->warga->nama }}</td>
                            @foreach ($kriteria as $kr)
                                <td>
                                    @if (isset($matriksUtility[$item->id][$kr->id]))
                                        {{ number_format($matriksUtility[$item->id][$kr->id], 4) }}
                                    @else
                                        -
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- Hasil Perhitungan Akhir -->
            <div class="section-title">Hasil Perhitungan Akhir</div>
            
            <div class="rumus">
                <strong>Rumus Nilai Akhir MAUT:</strong><br>
                V<sub>i</sub> = Σ w<sub>j</sub> × u<sub>ij</sub>
            </div>

            <table>
                <thead>
                    <tr>
                        <th style="width: 60px">Peringkat</th>
                        <th style="width: 100px">NIK</th>
                        <th style="width: 200px">Nama Penerima</th>
                        <th style="width: 150px">Korong</th>
                        <th style="width: 100px">Nilai Akhir</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $sortedHasilAkhir = $hasilAkhir;
                        arsort($sortedHasilAkhir);
                        $rank = 1;
                    @endphp
                    @foreach ($sortedHasilAkhir as $id_kandidat => $nilai)
                        @php
                            $kandidatItem = $kandidat->firstWhere('id', $id_kandidat);
                        @endphp
                        @if ($kandidatItem)
                            <tr>
                                <td><strong>{{ $rank }}</strong></td>
                                <td>{{ $kandidatItem->warga->nik }}</td>
                                <td class="text-left">{{ $kandidatItem->warga->nama }}</td>
                                <td class="text-left">{{ $kandidatItem->warga->korong->nama_korong }}</td>
                                <td><strong>{{ number_format($nilai, 4) }}</strong></td>
                            </tr>
                            @php $rank++; @endphp
                        @endif
                    @endforeach
                </tbody>
            </table>

            <!-- Kesimpulan -->
            <div class="section-title">Kesimpulan</div>
            <p style="text-align: justify; font-size: 11px; line-height: 1.5;">
                Berdasarkan hasil perhitungan menggunakan metode Multi Attribute Utility Theory (MAUT), 
                telah diperoleh ranking penerima bantuan untuk periode <strong>{{ $periode->nama_periode }}</strong>
                @if($korong) 
                    di Korong <strong>{{ $korong->nama_korong }}</strong>
                @else
                    untuk semua korong
                @endif. 
                Kandidat dengan nilai utility tertinggi adalah 
                @php
                    $topCandidate = $kandidat->firstWhere('id', array_key_first($sortedHasilAkhir));
                @endphp
                @if($topCandidate)
                    <strong>{{ $topCandidate->warga->nama }}</strong> 
                    dengan nilai <strong>{{ number_format(reset($sortedHasilAkhir), 4) }}</strong>.
                @endif
                Metode MAUT menggunakan pendekatan normalisasi Min-Max dan perhitungan utility untuk memberikan 
                hasil yang optimal dalam proses pengambilan keputusan.
            </p>

        @else
            <div style="text-align: center; margin: 50px 0; font-size: 14px; color: #666;">
                Tidak ada data kandidat untuk ditampilkan
            </div>
        @endif

        <!-- Footer -->
        <div class="footer">
            <div class="ttd">
                <p>Mengetahui,</p>
                <p><strong>Wali Nagari</strong></p>
                <div style="margin-top: 10px;">
                    <img src="{{ asset('images/private/users/' . $waliNagari->ttd) }}" alt="TTD Wali Nagari" style="height:80px;">
                </div>
                @if ($waliNagari)
                    <p><strong>{{ $waliNagari->nama }}</strong></p>
                    @if (isset($waliNagari->nip))
                        <p>NIP. {{ $waliNagari->nip }}</p>
                    @endif
                @else
                    {{-- Fallback ke cara lama jika data arsip tidak ada --}}
                    @foreach ($users as $user)
                        @if ($user->role == 'Wali Nagari')
                            <p><strong>{{ $user->nama }}</strong></p>
                            @if (isset($user->nip))
                                <p>NIP. {{ $user->nip }}</p>
                            @endif
                            @break
                        @endif
                    @endforeach
                @endif
            </div>
            <div class="ttd">
                <p>Padang Pariaman, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
                @if ($korong)
                    <p><strong>Wali Korong {{ $korong->nama_korong }}</strong></p>
                    <div style="margin-top: 10px;">
                        <img src="{{ asset('images/private/users/' . $waliKorong->ttd) }}" alt="TTD Wali Korong" style="height:80px;">
                    </div>
                    @if ($waliKorong)
                        <p><strong>{{ $waliKorong->nama }}</strong></p>
                        @if (isset($waliKorong->nip))
                            <p>NIP. {{ $waliKorong->nip }}</p>
                        @endif
                    @else
                        {{-- Fallback ke cara lama jika data arsip tidak ada --}}
                        @foreach ($users as $user)
                            @if ($user->role == 'Wali Korong' && isset($user->korong) && $user->korong->nama_korong == $korong->nama_korong)
                                <p><strong>{{ $user->nama }}</strong></p>
                                @if (isset($user->nip))
                                    <p>NIP. {{ $user->nip }}</p>
                                @endif
                                @break
                            @endif
                        @endforeach
                    @endif
                @endif
            </div>
        </div>
    </div>

    <script>
        // Auto print saat halaman dimuat (optional)
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>