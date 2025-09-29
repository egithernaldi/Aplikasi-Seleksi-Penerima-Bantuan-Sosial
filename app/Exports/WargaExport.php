<?php

namespace App\Exports;

use App\Exports\Sheet\KorongSheet;
use App\Exports\Sheet\TemplateWargaSheet;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class WargaExport implements WithMultipleSheets
{
    use Exportable;

    public function sheets(): array
    {
        $sheets = [];

        $sheets[] = new TemplateWargaSheet();
        $sheets[] = new KorongSheet();

        return $sheets;
    }
}
