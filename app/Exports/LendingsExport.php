<?php

namespace App\Exports;

use App\Models\Lending;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class LendingsExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Lending::with('items')->get()->map(function ($lending) {
            return [
                'ID' => $lending->id,
                'Name' => $lending->name,
                'Description' => $lending->description,
                'Date Borrowed' => $lending->date_borrowed,
                'Date Returned' => $lending->date_returned,
                'Items' => $lending->items->map(function ($item) {
                    return $item->name . ' (' . $item->pivot->total . ')';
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
}