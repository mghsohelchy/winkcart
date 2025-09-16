<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class CartController extends Controller
{
    /** Show cart */
    public function index()
    {
        $cart = $this->buildCartCollection();
        return view('cart.index', compact('cart'));
    }

    /** Add to cart */
    public function add(Request $request, $id)
    {
        $qty  = max(1, (int) $request->input('qty', 1));
        $cart = session('cart', []);

        $cart[$id] = ($cart[$id] ?? 0) + $qty;
        session(['cart' => $cart]);

        return back()->with('success','Added to cart');
    }

    /** Update qty */
    public function update(Request $request, $id)
    {
        $qty  = max(1, (int) $request->input('qty', 1));
        $cart = session('cart', []);
        if (isset($cart[$id])) $cart[$id] = $qty;
        session(['cart' => $cart]);

        return back()->with('success','Cart updated');
    }

    /** Remove item */
    public function remove($id)
    {
        $cart = session('cart', []);
        unset($cart[$id]);
        session(['cart' => $cart]);

        return back()->with('success','Item removed');
    }

    /** Clear all */
    public function clear()
    {
        session()->forget('cart');
        return back()->with('success','Cart cleared');
    }

    /** Build displayable cart collection from session */
    private function buildCartCollection()
    {
        $cart = session('cart', []); // [product_id => qty]
        if (empty($cart)) return collect();

        try {
            $products = Product::query()->whereIn('id', array_keys($cart))->get()->keyBy('id');
            return collect($cart)->map(function ($qty, $id) use ($products) {
                $p = $products->get($id);
                if (!$p) return null;
                return (object)[
                    'id'         => $p->id,
                    'name'       => $p->name,
                    'price'      => (int) $p->price,
                    'qty'        => (int) $qty,
                    'image_url'  => $p->image_url,
                ];
            })->filter()->values();
        } catch (\Throwable $e) {
            // fallback: show ids only
            return collect($cart)->map(fn($qty,$id) => (object)[
                'id'=>$id,'name'=>"Product #$id",'price'=>0,'qty'=>$qty,'image_url'=>null
            ])->values();
        }
    }
}
