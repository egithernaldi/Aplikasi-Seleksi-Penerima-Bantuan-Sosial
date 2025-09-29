<?php

namespace App\Imports;

use App\Models\Warga;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\WithStartRow;

class WargaImport implements ToModel, WithHeadingRow, WithValidation, WithStartRow
{
    use Importable;

    public function startRow(): int
    {
        return 12;
    }

    public function model(array $row)
    {
        $jekel = $this->transformGender($row['jekel']);

        // Jika user login adalah Wali Korong, id_korong diambil dari user login
        $id_korong = $row['id_korong'] ?? null;
        if (Auth::check() && Auth::user()->role == 'Wali Korong') {
            $id_korong = Auth::user()->id_korong;
        }

        // Simpan data ke dalam database
        $warga = new Warga([
            'nik' => $row['nik'],
            'no_kk' => $row['no_kk'],
            'nama' => $row['nama'],
            'alamat' => $row['alamat'],
            'jekel' => $jekel,
            'tgl_lahir' => $row['tgl_lahir'],
            'tmp_lahir' => $row['tmp_lahir'],
            'telepon' => $row['telepon'],
            'id_korong' => $id_korong,
            'status' => 'perwakilan',
        ]);

        return $warga;
    }

    public function rules(): array
    {
        $rules = [
            'nik' => 'required|string',
            'no_kk' => 'required|string',
            'nama' => 'required|string',
            'alamat' => 'required|string',
            'jekel' => 'required|in:L,P',
            'tgl_lahir' => 'required|string',
            'tmp_lahir' => 'required|string',
            'telepon' => 'required|string',
        ];

        // Hanya validasi id_korong jika bukan Wali Korong
        if (!Auth::check() || Auth::user()->role !== 'Wali Korong') {
            $rules['id_korong'] = 'required|numeric';
        }

        return $rules;
    }

    public function customValidationMessages(): array
    {
        return [
            'nik.required' => 'NIK harus diisi.',
            'no_kk.required' => 'Nomor KK harus diisi.',
            'nama.required' => 'Nama harus diisi.',
            'alamat.required' => 'Alamat harus diisi.',
            'id_korong.required' => 'Nomor Korong harus diisi.',
            'id_korong.numeric' => 'Nomor Korong harus berupa angka.',
            'jekel.required' => 'Jenis kelamin harus diisi.',
            'jekel.in' => 'Jenis kelamin tidak valid.',
            'tgl_lahir.required' => 'Tanggal Lahir harus diisi.',
            'tmp_lahir.required' => 'Tempat Lahur harus diisi.',
            'telepon.required' => 'Telepon harus diisi.',
        ];
    }

    private function transformGender($jekel)
    {
        return $jekel === 'L' ? 'Laki-laki' : 'Perempuan';
    }
}
