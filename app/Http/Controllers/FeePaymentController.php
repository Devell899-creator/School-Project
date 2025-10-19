<?php

namespace App\Http\Controllers;

use App\Models\FeePayment;
use App\Models\Student;
use App\Models\FeeCategory;
use Illuminate\Http\Request;

class FeePaymentController extends Controller
{
    public function index()
    {
        $payments = FeePayment::with(['student','category'])->get();
        return view('backend.fee-payments.index', compact('payments'));
    }

    public function create()
    {
        $students = Student::all();
        $categories = FeeCategory::all();
        return view('backend.fee-payments.create', compact('students','categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required',
            'fee_category_id' => 'required',
            'amount_paid' => 'required|numeric',
            'payment_date' => 'required|date',
        ]);

        FeePayment::create($request->all());

        return redirect()->route('fee-payments.index')->with('success','Fee Payment recorded successfully');
    }

    public function edit($id)
    {
        $feePayment = FeePayment::findOrFail($id);
        $students = Student::all();
        $categories = FeeCategory::all();

        return view('backend.fee-payments.edit', compact('feePayment','students','categories'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'student_id' => 'required',
            'fee_category_id' => 'required',
            'amount_paid' => 'required|numeric',
            'payment_date' => 'required|date',
        ]);

        $feePayment = FeePayment::findOrFail($id);
        $feePayment->update($request->all());

        return redirect()->route('fee-payments.index')->with('success','Fee Payment updated successfully');
    }

    public function destroy($id)
    {
        $feePayment = FeePayment::findOrFail($id);
        $feePayment->delete();
        
        return redirect()->route('fee-payments.index')->with('success','Fee Payment deleted successfully');
    }
}
