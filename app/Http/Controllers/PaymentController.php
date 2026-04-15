<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with('order.user')->get();
        return view('payments.index', compact('payments'));
    }

    public function create($orderId)
    {
        $order = Order::findOrFail($orderId);
        return view('payments.create', compact('order'));
    }

    public function store(Request $request, $orderId)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0',
        ]);

        $order = Order::findOrFail($orderId);

        Payment::create([
            'order_id' => $order->id,
            'amount' => $request->amount,
            'status' => 'paid',
        ]);

        $order->update(['status' => 'completed']);

        return redirect()->route('payments.index')->with('success', 'Payment processed successfully.');
    }
}
