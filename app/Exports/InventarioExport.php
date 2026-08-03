<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class InventarioExport implements FromCollection, WithHeadings, WithMapping
{
    protected $escaneos;

    public function __construct($escaneos)
    {
        $this->escaneos = $escaneos;
    }

    public function collection()
    {
        return $this->escaneos;
    }

    public function headings(): array
    {
        return [
            'ID',
            'SKU',
            'Cantidad',
            'Metro',
            'Hora de Escaneo',
            'Sincronizado en'
        ];
    }

    public function map($item): array
    {
        return [
            $item->id,
            $item->sku,
            $item->cantidad,
            $item->metro,
            $item->fecha,
            $item->created_at->format('d-m-Y H:i'),
        ];
    }
}