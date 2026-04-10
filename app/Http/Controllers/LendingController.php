<?php

namespace App\Http\Controllers;

use App\Models\Lending;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Exports\LendingsExport;
use Maatwebsite\Excel\Facades\Excel;

class LendingController extends Controller
{
    public function getLending()
    {
        $lending = Lending::with('items')->get();
        return response()->json($lending);
    }

    public function showLending()
    {
        $lendings = Lending::with('items')->get();
        return view('lending.show-lending', compact('lendings'));
    }

    public function showLendingsByItem($itemId)
    {
        $item = Item::findOrFail($itemId);
        $lendings = Lending::with('items')
            ->whereHas('items', function ($query) use ($itemId) {
                $query->where('item_id', $itemId);
            })
            ->get();
        return view('lending.show-lending-by-item', compact('lendings', 'item'));
    }

    public function addLendingForm()
    {
        $items = Item::all();
        return view('lending.add-lending', compact('items'));
    }

    public function editLendingForm($id)
    {
        $lending = Lending::with('items')->findOrFail($id);
        return view('lending.edit-lending', compact('lending'));
    }

    public function addLending(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'description' => 'nullable|string',
            'items' => 'required|array',
            'items.*.item_id' => 'required|exists:items,id',
            'items.*.total' => 'required|integer|min:1'
        ]);

        $lending = Lending::create([
            'name' => $request->name,
            'description' => $request->description,
            'date_borrowed' => now()->setTimezone('Asia/Jakarta'),
            'edited_by' => Auth::id() ?? 1
        ]);

        $pivotData = [];

        foreach ($request->items as $itemData) {
            $item = Item::findOrFail($itemData['item_id']);

            if ($item->available_total < $itemData['total']) {
                return response()->json(['error' => 'stok tidak cukup untuk item ' . $item->name]);
            }

            $pivotData[$item->id] = ['total' => $itemData['total']];
            $item->lending_total += $itemData['total'];
            $item->available_total -= $itemData['total'];
            $item->save();
        }

        $lending->items()->attach($pivotData);

        return redirect()->route('show.lending')->with('success', 'Lending berhasil ditambahkan');
    }

    public function editLending($id)
    {
        $lending = Lending::with('items')->findOrFail($id);

        if ($lending->date_returned) {
            return response()->json(['message' => 'sudah di kembalikan']);
        }

        $lending->update(['date_returned' => now()->setTimezone('Asia/Jakarta')]);

        foreach ($lending->items as $item) {
            $item->lending_total -= $item->pivot->total;
            $item->available_total += $item->pivot->total;
            $item->save();
        }

        return redirect()->route('show.lending')->with('success', 'Lending berhasil dikembalikan');
    }

    public function deleteLending($id)
    {
        $lending = Lending::with('items')->findOrFail($id);

        if (!$lending->date_returned) {
            foreach ($lending->items as $item) {
                $item->lending_total -= $item->pivot->total;
                $item->available_total += $item->pivot->total;
                $item->save();
            }
        }

        $lending->delete();
        return redirect()->route('show.lending')->with('success', 'Lending berhasil dihapus');
    }

    public function exportLendings()
    {
        return Excel::download(new LendingsExport, 'lendings.xlsx');
    }
}