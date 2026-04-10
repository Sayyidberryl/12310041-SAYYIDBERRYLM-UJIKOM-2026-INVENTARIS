<?php

namespace App\Exports;

use App\Models\Lending;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\BeforeSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class LendingsExport implements FromCollection, WithHeadings, WithCustomStartCell, WithEvents
{
    public function collection()
    {
        return Lending::with('items')->get()->map(function ($lending) {
            return [
                'ID' => $lending->id,
                'Name' => $lending->name,
                'Description' => $lending->description,
                'Date Borrowed' => $lending->date_borrowed ? $lending->date_borrowed->format('Y-m-d H:i') : '',
                'Date Returned' => $lending->date_returned ? $lending->date_returned->format('Y-m-d H:i') : '',
                'Items' => $lending->items->map(function ($item) {
                    return $item->name . ' (' . ($item->pivot->total ?? 0) . ')';
                })->join(', '),
            ];
        });
    }

    public function headings(): array
    {
        return [
            'ID',
            'Name',
            'Description',
            'Date Borrowed',
            'Date Returned',
            'Items',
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

                $sheet->setCellValue('A1', 'DATA PEMINJAMAN');
                $sheet->mergeCells('A1:F1');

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