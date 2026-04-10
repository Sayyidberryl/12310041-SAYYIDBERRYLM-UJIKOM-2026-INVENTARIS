<?php

namespace App\Exports;

use App\Models\Item;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\BeforeSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class ItemsExport implements FromCollection, WithHeadings, WithCustomStartCell, WithEvents
{
    public function collection()
    {
        return Item::with('categories')->get()->map(function ($item) {
            return [
                'ID' => $item->id,
                'Name' => $item->name,
                'Total' => $item->total,
                'Available' => $item->available_total,
                'Repair' => $item->repair_total,
                'Lending' => $item->lending_total,
                'Categories' => $item->categories->pluck('name')->join(', '),
            ];
        });
    }

    public function headings(): array
    {
        return [
            'ID',
            'Name',
            'Total',
            'Available',
            'Repair',
            'Lending',
            'Categories',
        ];
    }

    public function startCell(): string
    {
        return 'A2';
    }

    public function registerEvents(): array
    {
        return [
            BeforeSheet::class => function ($event) {
                $sheet = $event->sheet->getDelegate();

                $sheet->setCellValue('A1', 'DATA BARANG');
                $sheet->mergeCells('A1:G1');

                $sheet->getStyle('A1')->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER)
                    ->setVertical(Alignment::VERTICAL_CENTER);

                $sheet->getStyle('A1')->getFont()
                    ->setBold(true)
                    ->setSize(16);
            },
        ];
    }
}