<?php

namespace App\Http\Controllers;
use App\Models\Category;
use App\Models\DivisionPj;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function showCategory()
    {
        $categories = Category::with('divisionPj')->get();
        return view('categories.get-category', compact('categories'));
    }

    public function getCategory()
    {
        $categories = Category::with('divisionPj')->get();
        return view('categories.get-category', compact('categories'));
    }

    public function addCategoryForm()
    {
        $divisionPj = DivisionPj::all();
        return view('categories.add-category', compact('divisionPj'));
    }
    public function addCategory(Request $request)
    {
      $request->validate([
        'name' => 'required',
        'division_pj_id' => 'required|exists:division_pjs,id'    
      ]);

        Category::create([
            'name' => $request->name,
            'division_pj_id' => $request->division_pj_id
        ]);

        return redirect()->route('show.category')->with('success', 'Category berhasil ditambahkan');
    }

    public function editCategoryForm($id)
    {
        $category = Category::findOrFail($id);
        $divisionPj = DivisionPj::all();
        return view('categories.edit-category', compact('category', 'divisionPj'));
    }   


    public function editCategory(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'division_pj_id' => 'required|exists:division_pjs,id'
        ]);

        $category->update([
            'name' => $request->name,
            'division_pj_id' => $request->division_pj_id
        ]);

        return redirect()->route('show.category')->with('success', 'Category berhasil diupdate');
    }

    public function deleteCategory($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();
        return redirect()->route('show.category')->with('success', 'Category berhasil dihapus');
    }
}