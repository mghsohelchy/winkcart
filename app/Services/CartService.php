<?php

namespace App\Services;

use App\Models\CartItem;
use App\Models\Product;

class CartService
{
    /** Return collection of cart line items with product snapshot */
    public function items()
    {
        $user = auth()->user();

        if ($user) {
            $rows = CartItem::with('product')->where('user_id', $user->id)->get();
            return $rows->map(function ($row) {
                $p = $row->product;
                return (object) [
                    'id'        => $p?->id ?? $row->product_id,
                    'name'      => $p?->name ?? "Product #{$row->product_id}",
                    'price'     => (int) ($p?->price ?? 0),
                    'qty'       => (int) $row->qty,
                    'image_url' => $p?->image_url,
                ];
            });
        }

        // guest: session cart
        $cart = session('cart', []); // [product_id => qty]
        if (empty($cart)) return collect();

        $products = Product::whereIn('id', array_keys($cart))->get()->keyBy('id');
        return collect($cart)->map(function ($qty, $id) use ($products) {
            $p = $products->get($id);
            return (object) [
                'id'        => $id,
                'name'      => $p?->name ?? "Product #$id",
                'price'     => (int) ($p?->price ?? 0),
                'qty'       => (int) $qty,
                'image_url' => $p?->image_url,
            ];
        })->values();
    }

    /** Add quantity to a product line */
    public function add(int $productId, int $qty = 1): void
    {
        $qty = max(1, $qty);
        $user = auth()->user();

        if ($user) {
            $row = CartItem::firstOrNew(['user_id'=>$user->id, 'product_id'=>$productId]);
            $row->qty = (int) $row->qty + $qty;
            $row->save();
            return;
        }

        $cart = session('cart', []);
        $cart[$productId] = ($cart[$productId] ?? 0) + $qty;
        session(['cart' => $cart]);
    }

    /** Set/replace quantity */
    public function update(int $productId, int $qty): void
    {
        $qty = max(1, $qty);
        $user = auth()->user();

        if ($user) {
            CartItem::where(['user_id'=>$user->id, 'product_id'=>$productId])->update(['qty'=>$qty]);
            return;
        }

        $cart = session('cart', []);
        if (isset($cart[$productId])) $cart[$productId] = $qty;
        session(['cart' => $cart]);
    }

    /** Remove a line */
    public function remove(int $productId): void
    {
        $user = auth()->user();

        if ($user) {
            CartItem::where(['user_id'=>$user->id, 'product_id'=>$productId])->delete();
            return;
        }

        $cart = session('cart', []);
        unset($cart[$productId]);
        session(['cart' => $cart]);
    }

    /** Empty cart */
    public function clear(): void
    {
        $user = auth()->user();

        if ($user) {
            CartItem::where('user_id', $user->id)->delete();
            return;
        }

        session()->forget('cart');
    }

    /** Totals */
    public function count(): int
    {
        return (int) $this->items()->sum('qty');
    }

    public function total(): int
    {
        return (int) $this->items()->reduce(fn ($sum, $i) => $sum + ($i->price * $i->qty), 0);
    }
}
