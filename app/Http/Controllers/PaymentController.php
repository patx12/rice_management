<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with('order.rice')->latest()->get();
        return view('payments.index', compact('payments'));
    }

    public function show(Payment $payment)
    {
        $payment->load('order.rice');
        return view('payments.show', compact('payment'));
    }

    public function update(Request $request, Payment $payment)
    {
        $payment->update([
            'status' => $request->status
        ]);

        return back()->with('success', 'Payment updated successfully!');
    }
}