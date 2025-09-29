<?php

namespace App\Exports\Sheet;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\WithColumnWidths;

class TemplateWargaSheet implements FromView, ShouldAutoSize, WithStyles, WithColumnWidths
{
    public function view(): View
    {
        return view('content.warga.export');
    }

    public function columnWidths(): array
    {
        $columns = [
            'A' => 30,
            'B' => 30,
            'C' => 30,
            'D' => 30,
        ];

        
        if (auth()->check() && in_array(auth()->user()->role, ['Wali Korong'])) {
            $columns['E'] = 30;
            $columns['F'] = 30;
            $columns['G'] = 30;
            $columns['H'] = 30;
        } else {
            $columns['E'] = 30;
            $columns['F'] = 30;
            $columns['G'] = 30;
            $columns['H'] = 30;
            $columns['I'] = 30;
        }

        return $columns;
    }

    public function styles(Worksheet $sheet)
    {
        // Aturan dan styling yang sudah ada
        $sheet->mergeCells('A2:M2');
        $sheet->mergeCells('A3:M3')->setCellValue('A3', "1. Data yang Diisi merupakan perwakilan setiap Keluarga.");
        $sheet->mergeCells('A4:M4')->setCellValue('A4', "2. Isi pada kolom yang disediakan.");
        $sheet->mergeCells('A5:M5')->setCellValue('A5', "3. Isi tanggal lahir dengan type text format 'YYYY-MM-DD'");
        $sheet->mergeCells('A6:M6')->setCellValue('A6', "4. Semua judul dengan tanda * Wajib diisi,");
        $sheet->mergeCells('A7:M7')->setCellValue('A7', "5. Jenis kelamin 'L' Laki-laki, dan 'P' untuk Perempuan.");
        if (!auth()->check() || auth()->user()->role !== 'Wali Korong') {
            $sheet->mergeCells('A8:M8')->setCellValue('A8', "6. Isi Korong dengan Nomor Urut Korong yang bisa dilihat di Sheet Korong");
        }
        $sheet->mergeCells('A10:M10');
        $sheet->getStyle('A11:N11')->getFont()->setBold(true);

        $sheet->getStyle('A11')->getFont()->setBold(true)->getColor()->setARGB('D2691E');
        $sheet->getStyle('B11')->getFont()->setBold(true)->getColor()->setARGB('80ff0000');
        $sheet->getStyle('C11')->getFont()->setBold(true)->getColor()->setARGB('80ff0000');

        $sheet->getStyle('A11:I100')->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000']
                ],
            ],
        ]);

        $sheet->getRowDimension(1)->setVisible(false);
        $sheet->getStyle('A2:S10')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
            ->getStartColor()->setARGB('FFFFFF00');
        $sheet->getStyle('A10:S10')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
            ->getStartColor()->setARGB('80ff0000');
        $sheet->getTabColor()->setRGB('FFFFFF00');

        // Tambahan: Atur format teks untuk kolom tertentu (misalnya A untuk nik)
        $sheet->getStyle('A12:A100')->getNumberFormat()->setFormatCode('@');
        $sheet->getStyle('B12:B100')->getNumberFormat()->setFormatCode('@');
        $sheet->getStyle('F12:G100')->getNumberFormat()->setFormatCode('@');
        $sheet->getStyle('H12:I100')->getNumberFormat()->setFormatCode('@');
        // Sesuaikan kolom lain sesuai kebutuhan
    }
}