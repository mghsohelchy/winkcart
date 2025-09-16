<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    /** Show checkout page */
    public function index()
    {
        // Build cart collection from session
        $cart = collect(session('cart', []))->map(function ($qty, $id) {
            $product = Product::find($id);
            if (!$product) return null;

            return (object)[
                'id'        => $product->id,
                'name'      => $product->name,
                'price'     => $product->price,
                'qty'       => $qty,
                'image_url' => $product->image_url,
            ];
        })->filter()->values();

        return view('checkout.index', compact('cart'));
    }

    /** Place order */
    public function place(Request $request)
    {
        $request->validate([
            'name'           => 'required|string|max:255',
            'email'          => 'required|email',
            'address'        => 'required|string',
            'phone'          => 'required|string',
            'payment_method' => 'required|string|in:cod,card',
        ]);

        // Build cart
        $cart = collect(session('cart', []))->map(function ($qty, $id) {
            $product = Product::find($id);
            if (!$product) return null;

            return (object)[
                'id'        => $product->id,
                'name'      => $product->name,
                'price'     => $product->price,
                'qty'       => $qty,
                'image_url' => $product->image_url,
            ];
        })->filter()->values();

        if ($cart->isEmpty()) {
            return redirect()->back()->with('error', 'Cart is empty.');
        }

        // Calculate total
        $grandTotal = $cart->sum(fn($item) => $item->price * $item->qty);

        // Create Order
        $order = Order::create([
            'user_id'       => Auth::id(),
            'name'          => $request->name,
            'email'         => $request->email,
            'phone'         => $request->phone,
            'address'       => $request->address,
            'payment_method'=> $request->payment_method,
            'total'         => $grandTotal,
            'status'        => 'pending',
        ]);

        // Create Order Items
        foreach ($cart as $item) {
            OrderItem::create([
                'order_id'  => $order->id,
                'product_id'=> $item->id,
                'price'     => $item->price,
                'qty'       => $item->qty,
                'subtotal'  => $item->price * $item->qty,
            ]);
        }

        // Recalc total from items (safety)
        $order->recalcTotal();

        // Clear cart
        session()->forget('cart');

        return redirect()->route('dashboard.user')
            ->with('success', 'Order placed successfully!');
    }
}
