<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    // Show all payments on the dashboard
    public function index()
    {
        $payments = Payment::where('user_id', 1)->get(); // Replace '1' with Auth::id() if login is used
        return view('dashboard', compact('payments'));
    }

    // Show form to add new payment
    public function create()
    {
        return view('create-payment');
    }

    // Store new payment
    public function store(Request $request)
    {
        Payment::create([
            'user_id' => 1, // Replace with Auth::id() if using login
            'name' => $request->name,
            'due_date' => $request->due_date,
            'reminder_date' => $request->reminder_date,
            'amount' => $request->amount,
            'status' => $request->status,
            'reminder_on' => $request->has('reminder_on') ? 1 : 0,
        ]);

        return redirect('/')->with('success', 'Payment added successfully.');
    }

    // Show form to edit payment
    public function edit($id)
    {
        $payment = Payment::findOrFail($id);
        return view('edit-payment', compact('payment'));
    }

    // Update payment
    public function update(Request $request, $id)
    {
        $payment = Payment::findOrFail($id);
        $payment->update([
            'name' => $request->name,
            'due_date' => $request->due_date,
            'reminder_date' => $request->reminder_date,
            'amount' => $request->amount,
            'status' => $request->status,
            'reminder_on' => $request->has('reminder_on') ? 1 : 0,
        ]);

        return redirect('/')->with('success', 'Payment updated successfully.');
    }

    // Delete payment
    public function destroy($id)
    {
        Payment::destroy($id);
        return redirect('/')->with('success', 'Payment deleted successfully.');
    }
}
