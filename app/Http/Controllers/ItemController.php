<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Exports\ItemsExport;
use Maatwebsite\Excel\Facades\Excel;

class ItemController extends Controller
{
    public function getItem()
    {
        $items = Item::with('categories')->get();
        return response()->json($items);
    }

    public function showFormAddItem()
    {
        $categories = Category::all();
        return view('item.add-item', compact('categories'));
    }


    public function showItem()
    {
        $items = Item::with('categories')->get();
        return view('item.get-item', compact('items'));
    }

    public function editItemForm($id)
    {
        $item = Item::with('categories')->findOrFail($id);
        $categories = Category::all();
        return view('item.edit-item', compact('item', 'categories'));
    }

    public function addItem(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'total' => 'required|integer',
            'category_ids' => 'required|array|max:2',
            'category_ids.*' => 'exists:categories,id',
        ]);

        try {
            $item = Item::create([
                'name' => $request->name,
                'total' => $request->total,
                'repair_total' => 0,
                'available_total' => $request->total,
                'lending_total' => 0
            ]);

            $item->categories()->attach($request->category_ids);

            return redirect()->route('show.item')->with('success', 'Item berhasil ditambahkan');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menambahkan item: ' . $e->getMessage());
        }
    }

    public function editItem(Request $request, $id)
    {
        $item = Item::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'total' => 'required|integer',
            'category_ids' => 'required|array|max:2',
            'category_ids.*' => 'exists:categories,id',
            'broke_items' => 'nullable|integer'
        ]);

        try {
            $repair = $request->broke_items ?? 0;
            $lending = $item->lending_total ?? 0;

            $item->update([
                'name' => $request->name,
                'total' => $request->total,
                'repair_total' => $repair,
                'available_total' => $request->total - $repair - $lending
            ]);

            $item->categories()->sync($request->category_ids);

            return redirect()->route('show.item')->with('success', 'Item berhasil diupdate');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal update item: ' . $e->getMessage());
        }
    }

    public function deleteItem($id)
    {
        $item = Item::findOrFail($id);
        $item->delete();
        return redirect()->route('show.item')->with('success', 'Item berhasil dihapus');
    }

    public function exportItems()
    {
        return Excel::download(new ItemsExport, 'items.xlsx');
    }
}
