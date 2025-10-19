<?php

namespace App\Http\Controllers;

use App\Models\FeeCategory;
use Illuminate\Http\Request;

class FeeCategoryController extends Controller
{
    public function index()
    {
        $categories = FeeCategory::all();
        return view('backend.fee_categories.index', compact('categories'));

    }

    public function create()
    {
        return view('backend.fee_categories.create');
    }

    public function store(Request $request)
    {
       $request->validate([
          'name' => 'required|string|max:255',
          'description' => 'nullable|string',
        ]);

       FeeCategory::create([
          'name' => $request->name,
          'description' => $request->description,
        ]);

        return redirect()->route('fee-categories.index')->with('success', 'Fee Category created successfully');
    }

    public function edit($id)
    {
       $feeCategory = FeeCategory::findOrFail($id);
       return view('backend.fee_categories.edit', compact('feeCategory'));

    }

    public function update(Request $request, $id)
    {
        $request->validate([
          'name' => 'required|string|max:255',
          'description' => 'nullable|string',
        ]);

        $feeCategory = FeeCategory::findOrFail($id);
        $feeCategory->update([
          'name' => $request->name,
          'description' => $request->description,
        ]);

    return redirect()->route('fee-categories.index')->with('success','Fee Category updated successfully');
    }

    public function destroy($id)
    {
       $feeCategory = FeeCategory::findOrFail($id);
       $feeCategory->delete();

       return redirect()->route('fee-categories.index')->with('success', 'Fee Category deleted successfully');
    }

}
