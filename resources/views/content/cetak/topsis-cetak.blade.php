<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Hasil Perhitungan TOPSIS</title>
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
                <div>2</div>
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
            <h2>Technique for Order Preference by Similarity to Ideal Solution (TOPSIS)</h2>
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
        
            <!-- Matriks Keputusan Awal -->
            <div class="section-title">Matriks Keputusan Awal</div>
            
            <table>
                <thead>
                    <tr>
                        <th rowspan="2" style="width: 30px">No</th>
                        <th rowspan="2" style="width: 50px">NIK</th>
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
                <tfoot>
                    <tr style="background-color: #e9ecef;">
                        <td colspan="3" class="text-right"><strong>Bobot (W)</strong></td>
                        @foreach ($kriteria as $kr)
                            <td><strong>{{ $kr->bobot }}</strong></td>
                        @endforeach
                    </tr>
                </tfoot>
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

            <!-- Matriks Ternormalisasi -->
            <div class="section-title">Matriks Ternormalisasi</div>
            
            <div class="rumus">
                <strong>Rumus Normalisasi TOPSIS:</strong><br>
                r<sub>ij</sub> = x<sub>ij</sub> / √(Σx<sub>ij</sub>²)
            </div>

            <table>
                <thead>
                    <tr>
                        <th rowspan="2" style="width: 30px">No</th>
                        <th rowspan="2" style="width: 50px">NIK</th>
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
                            @foreach ($kriteria as $kr)
                                <td>
                                    @if (isset($normalisasi[$item->id][$kr->id]))
                                        {{ number_format($normalisasi[$item->id][$kr->id], 4) }}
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
                        <td colspan="3" class="text-right"><strong>Bobot (W)</strong></td>
                        @foreach ($kriteria as $kr)
                            <td><strong>{{ $kr->bobot }}</strong></td>
                        @endforeach
                    </tr>
                </tfoot>
            </table>

            <!-- Matriks Terbobot -->
            <div class="section-title">Matriks Terbobot</div>
            
            <div class="rumus">
                <strong>Rumus Matriks Terbobot:</strong><br>
                v<sub>ij</sub> = w<sub>j</sub> × r<sub>ij</sub>
            </div>

            <table>
                <thead>
                    <tr>
                        <th rowspan="2" style="width: 30px">No</th>
                        <th rowspan="2" style="width: 50px">NIK</th>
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
                            @foreach ($kriteria as $kr)
                                <td>
                                    @if (isset($terbobot[$item->id][$kr->id]))
                                        {{ number_format($terbobot[$item->id][$kr->id], 4) }}
                                    @else
                                        -
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- Solusi Ideal -->
            <div class="section-title">Solusi Ideal Positif dan Negatif</div>
            
            <div class="rumus">
                <strong>Solusi Ideal:</strong><br>
                - A<sup>+</sup> = {max(v<sub>ij</sub>) jika benefit; min(v<sub>ij</sub>) jika cost}<br>
                - A<sup>-</sup> = {min(v<sub>ij</sub>) jika benefit; max(v<sub>ij</sub>) jika cost}
            </div>

            <table>
                <thead>
                    <tr>
                        <th style="width: 200px">Solusi Ideal</th>
                        @foreach ($kriteria as $kr)
                            <th style="width: 60px">{{ $kr->nama_kriteria }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    <tr style="background-color: #e8f5e8;">
                        <td class="text-left"><strong>A+ (Positif)</strong></td>
                        @foreach ($kriteria as $kr)
                            <td>
                                @if (isset($solusiIdealPositif[$kr->id]))
                                    {{ number_format($solusiIdealPositif[$kr->id], 4) }}
                                @else
                                    -
                                @endif
                            </td>
                        @endforeach
                    </tr>
                    <tr style="background-color: #ffe8e8;">
                        <td class="text-left"><strong>A- (Negatif)</strong></td>
                        @foreach ($kriteria as $kr)
                            <td>
                                @if (isset($solusiIdealNegatif[$kr->id]))
                                    {{ number_format($solusiIdealNegatif[$kr->id], 4) }}
                                @else
                                    -
                                @endif
                            </td>
                        @endforeach
                    </tr>
                </tbody>
            </table>

            <!-- Jarak ke Solusi Ideal -->
            <div class="section-title">Jarak ke Solusi Ideal</div>
            
            <div class="rumus">
                <strong>Rumus Jarak:</strong><br>
                - D<sup>+</sup><sub>i</sub> = √Σ(v<sub>ij</sub> - A<sup>+</sup><sub>j</sub>)²<br>
                - D<sup>-</sup><sub>i</sub> = √Σ(v<sub>ij</sub> - A<sup>-</sup><sub>j</sub>)²
            </div>

            <table>
                <thead>
                    <tr>
                        <th style="width: 30px">No</th>
                        <th style="width: 50px">NIK</th>
                        <th style="width: 200px">Nama Penerima</th>
                        <th style="width: 100px">D+ (Positif)</th>
                        <th style="width: 100px">D- (Negatif)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($kandidat as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->warga->nik }}</td>
                            <td class="text-left">{{ $item->warga->nama }}</td>
                            <td>
                                @if (isset($jarakPositif[$item->id]))
                                    {{ number_format($jarakPositif[$item->id], 4) }}
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                @if (isset($jarakNegatif[$item->id]))
                                    {{ number_format($jarakNegatif[$item->id], 4) }}
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- Hasil Perhitungan Akhir -->
            <div class="section-title">Hasil Perhitungan Akhir</div>
            
            <div class="rumus">
                <strong>Rumus Nilai Preferensi:</strong><br>
                C<sub>i</sub> = D<sup>-</sup><sub>i</sub> / (D<sup>+</sup><sub>i</sub> + D<sup>-</sup><sub>i</sub>)
            </div>

            <table>
                <thead>
                    <tr>
                        <th style="width: 50px">Peringkat</th>
                        <th style="width: 50px">NIK</th>
                        <th style="width: 200px">Nama Penerima</th>
                        <th style="width: 150px">Korong</th>
                        <th style="width: 100px">Nilai Preferensi</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $sortedPreferensi = $preferensi;
                        arsort($sortedPreferensi);
                        $rank = 1;
                    @endphp
                    @foreach ($sortedPreferensi as $id_kandidat => $nilai)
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
                Berdasarkan hasil perhitungan menggunakan metode Technique for Order Preference by Similarity to Ideal Solution (TOPSIS), 
                telah diperoleh ranking penerima bantuan untuk periode <strong>{{ $periode->nama_periode }}</strong>
                @if($korong) 
                    di Korong <strong>{{ $korong->nama_korong }}</strong>
                @else
                    untuk semua korong
                @endif. 
                Kandidat dengan nilai preferensi tertinggi adalah 
                @php
                    $topCandidate = $kandidat->firstWhere('id', array_key_first($sortedPreferensi));
                @endphp
                @if($topCandidate)
                    <strong>{{ $topCandidate->warga->nama }}</strong> 
                    dengan nilai <strong>{{ number_format(reset($sortedPreferensi), 4) }}</strong>.
                @endif
                Metode TOPSIS menggunakan konsep kedekatan dengan solusi ideal positif dan solusi ideal negatif untuk menentukan ranking alternatif terbaik.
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
                <div class="ttd-space"></div>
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
                    <div class="ttd-space"></div>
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