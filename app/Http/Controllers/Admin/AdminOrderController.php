<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class AdminOrderController extends Controller
{
    /** GET /admin/orders */
    public function index()
    {
        // Load orders with user relation for listing
        $orders = Order::with('user')->latest()->paginate(20);

        return view('dashboard.admin.orders.index', compact('orders'));
    }

    /** GET /admin/orders/{order} */
    public function show(Order $order)
    {
        // Load order with items and product relation for detail view
        $order->load('items.product', 'user');

        return view('dashboard.admin.orders.show', compact('order'));
    }

    /** PATCH /admin/orders/{order}/status */
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,shipped,delivered,paid,cancelled',
        ]);

        $order->status = $request->status;
        $order->save();

        return back()->with('success', 'Order status updated.');
    }

    /** DELETE /admin/orders/{order} */
    public function destroy(Order $order)
    {
        $order->delete();

        return redirect()
            ->route('admin.orders.index')
            ->with('success', 'Order deleted.');
    }
}
