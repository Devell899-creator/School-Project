<?php

namespace App\Http\Controllers;

use App\Models\GradingScale;
use Illuminate\Http\Request;

class GradingScaleController extends Controller
{
    public function index()
    {
        $scales = GradingScale::orderBy('min_percentage','desc')->get();
        return view('backend.grading-scales.index', compact('scales'));
    }

    public function create()
    {
        return view('backend.grading-scales.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'grade' => 'required',
            'min_percentage' => 'required|integer',
            'max_percentage' => 'required|integer',
        ]);

        GradingScale::create($request->all());
        return redirect()->route('grading-scales.index')->with('success','Grade added successfully');
    }

    public function edit($id)
    {
        $scale = GradingScale::findOrFail($id);
        return view('backend.grading-scales.edit', compact('scale'));
    }

    public function update(Request $request, $id)
    {
        $scale = GradingScale::findOrFail($id);
        $scale->update($request->all());
        return redirect()->route('grading-scales.index')->with('success','Grade updated successfully');
    }

    public function destroy($id)
    {
        GradingScale::destroy($id);
        return redirect()->route('grading-scales.index')->with('success','Grade deleted');
    }

}
