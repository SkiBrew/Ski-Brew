<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        return view('cashier');
    }

   private function generateOrderNumber(): string
{
    $todayCount = Order::whereDate('created_at', today())
        ->distinct('transaction_id')
        ->count('transaction_id');
    return str_pad($todayCount + 1, 3, '0', STR_PAD_LEFT);
}

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'items'         => 'required|array',
            'items.*.name'  => 'required|string',
            'items.*.price' => 'required|numeric',
            'items.*.qty'   => 'required|integer|min:1',
        ]);

        $transactionId = 'TXN-' . strtoupper(uniqid());
        $orderNumber   = $this->generateOrderNumber();

        foreach ($validated['items'] as $item) {
            Order::create([
                'customer_name'  => $validated['customer_name'],
                'transaction_id' => $transactionId,
                'order_number'   => $orderNumber,
                'product_name'   => $item['name'],
                'price'          => $item['price'],
                'qty'            => $item['qty'],
                'status'         => 'paid',
                'prep_status'    => 'queued',
            ]);
        }

        return response()->json([
            'message'      => 'Order received! Awaiting payment.',
            'order_number' => $orderNumber,
        ], 201);
    }

    public function getPending()
    {
        return response()->json(
            Order::where('status', 'paid')
                 ->where('prep_status', 'queued')
                 ->orderBy('created_at', 'desc')
                 ->get()
        );
    }

    public function complete($id)
    {
        $order = Order::findOrFail($id);
        $order->update([
            'status'       => 'completed',
            'prep_status'  => 'pending',
            'cashier_name' => session('staff_name', 'Unknown'),
        ]);

        return response()->json(['message' => 'Payment confirmed! Order sent to Barista.']);
    }

    public function destroyTransaction($transactionId)
    {
        Order::where('transaction_id', $transactionId)
             ->update([
                 'status'       => 'cancelled',
                 'cashier_name' => session('staff_name', 'Unknown'),
             ]);

        return response()->json(['message' => 'Order voided successfully.']);
    }

    public function getHistory(Request $request)
    {
        $query = Order::whereIn('status', ['completed', 'cancelled']);

        if ($request->has('date') && $request->date != '') {
            $query->whereDate('updated_at', $request->date);
        }

        return response()->json(
            $query->orderBy('updated_at', 'desc')->get()
        );
    }

    public function getInventorySummary()
    {
        $products = Order::where('status', 'completed')
            ->select(
                'product_name as name',
                DB::raw('SUM(qty) as total_qty'),
                DB::raw('SUM(qty * price) as revenue')
            )
            ->groupBy('product_name')
            ->orderBy('revenue', 'desc')
            ->get();

        $summary = [
            'total'     => $products->sum('revenue'),
            'itemsSold' => $products->sum('total_qty'),
        ];

        return response()->json([
            'products' => $products,
            'summary'  => $summary,
        ]);
    }
}
