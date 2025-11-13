<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;
use Illuminate\Contracts\View\View;

class CartController extends Controller
{
    public function index(): View
    {
        $cart = $this->buildCart();

        return view('cart.index', [
            'items' => $cart,
            'total' => $cart->sum(fn ($item) => $item['total']),
        ]);
    }

    public function store(Request $request, Product $product): RedirectResponse
    {
        $quantity = (int) $request->input('quantity', 1);
        $this->addToCart($product, max(1, $quantity));

        return Redirect::route('cart.index')->with('status', 'Producto añadido al carrito.');
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $quantity = (int) $request->input('quantity', 1);
        $cart = Session::get('cart', []);
        if (isset($cart[$product->id])) {
            if ($quantity <= 0) {
                unset($cart[$product->id]);
            } else {
                $cart[$product->id]['quantity'] = $quantity;
                $cart[$product->id]['total'] = $quantity * $product->price;
            }
            Session::put('cart', $cart);
        }

        return Redirect::route('cart.index')->with('status', 'Carrito actualizado correctamente.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $cart = Session::get('cart', []);
        unset($cart[$product->id]);
        Session::put('cart', $cart);

        return Redirect::route('cart.index')->with('status', 'Producto eliminado del carrito.');
    }

    public function clear(): RedirectResponse
    {
        Session::forget('cart');

        return Redirect::route('cart.index')->with('status', 'Carrito vaciado.');
    }

    protected function addToCart(Product $product, int $quantity): void
    {
        $cart = Session::get('cart', []);
        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantity'] += $quantity;
            $cart[$product->id]['total'] = $cart[$product->id]['quantity'] * $product->price;
        } else {
            $cart[$product->id] = [
                'product_id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => $quantity,
                'total' => $product->price * $quantity,
                'image' => $product->primaryImage()?->path,
            ];
        }
        Session::put('cart', $cart);
    }

    protected function buildCart(): Collection
    {
        $cart = Session::get('cart', []);

        return collect($cart)->map(function ($item) {
            $item['money'] = money($item['price']);
            $item['money_total'] = money($item['total']);

            return $item;
        });
    }
}
