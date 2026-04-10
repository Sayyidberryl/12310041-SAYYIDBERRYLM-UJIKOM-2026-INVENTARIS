<?php

namespace App\Exports;

use App\Models\Item;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ItemsExport implements FromCollection, WithHeadings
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
}