<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Rice;
use App\Models\Payment;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('rice', 'payment')->latest()->get();
        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        $rices = Rice::all();
        return view('orders.create', compact('rices'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'rice_id'  => 'required',
            'quantity' => 'required|numeric|min:0.1',
        ]);

        $rice = Rice::findOrFail($request->rice_id);

        $total = $rice->price * $request->quantity;

        // ✅ 1. CREATE ORDER
        $order = Order::create([
            'rice_id'      => $request->rice_id,
            'quantity'     => $request->quantity,
            'total_amount' => $total,
        ]);

        // ✅ 2. AUTO CREATE PAYMENT
        $payment = Payment::create([
            'order_id'    => $order->id,
            'amount_paid' => $total,
            'status'      => 'unpaid',
        ]);

        // ✅ 3. REDIRECT TO PAYMENT PAGE
        return redirect()->route('payments.show', $payment->id);
    }

    public function show(Order $order)
    {
        $order->load('rice', 'payment');
        return view('orders.show', compact('order'));
    }
}