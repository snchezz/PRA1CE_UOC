<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CheckoutController extends Controller
{
    public function index(): View|RedirectResponse
    {
        if (!$this->hasCartItems()) {
            return Redirect::route('categories.index')->with('status', 'Añade productos al carrito antes de iniciar la compra.');
        }

        return view('checkout.index');
    }

    public function selectProcess(Request $request): RedirectResponse
    {
        $type = $request->validate([
            'process_type' => ['required', Rule::in(['registered', 'guest'])],
        ])['process_type'];

        Session::put('checkout.process_type', $type);

        return $type === 'registered'
            ? Redirect::route('checkout.registered')
            : Redirect::route('checkout.guest');
    }

    public function registeredForm(): View|RedirectResponse
    {
        if (!$this->hasCartItems()) {
            return Redirect::route('categories.index');
        }

        Session::put('checkout.process_type', 'registered');

        return view('checkout.registered');
    }

    public function registeredStore(Request $request): RedirectResponse
    {
        if (!$this->hasCartItems()) {
            return Redirect::route('categories.index');
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'password' => ['nullable', 'string', 'min:6'],
            'address' => ['required', 'string', 'max:500'],
        ]);

        $customer = Customer::firstOrNew(['email' => $data['email']]);
        $customer->name = $data['name'];
        $customer->address = $data['address'];
        if (! $customer->exists || ! empty($data['password'])) {
            $customer->password = Hash::make($data['password'] ?: Str::random(12));
        }
        $customer->save();

        Session::put('checkout.process_type', 'registered');
        Session::put('checkout.customer_id', $customer->id);
        Session::forget('checkout.guest');

        return Redirect::route('checkout.summary');
    }

    public function guestForm(): View|RedirectResponse
    {
        if (!$this->hasCartItems()) {
            return Redirect::route('categories.index');
        }

        Session::put('checkout.process_type', 'guest');

        return view('checkout.guest');
    }

    public function guestStore(Request $request): RedirectResponse
    {
        if (!$this->hasCartItems()) {
            return Redirect::route('categories.index');
        }

        $data = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'address' => ['required', 'string', 'max:500'],
        ]);

        Session::put('checkout.process_type', 'guest');
        Session::put('checkout.guest', $data);
        Session::forget('checkout.customer_id');

        return Redirect::route('checkout.summary');
    }

    public function summary(): View|RedirectResponse
    {
        if (!$this->hasCartItems()) {
            return Redirect::route('categories.index');
        }

        $type = Session::get('checkout.process_type');
        if (! $type) {
            return Redirect::route('checkout.index');
        }

        $cart = collect(Session::get('cart', []));
        $total = $cart->sum('total');
        $customer = null;
        $guest = null;

        if ($type === 'registered') {
            $customer = Customer::find(Session::get('checkout.customer_id'));
            if (! $customer) {
                return Redirect::route('checkout.registered');
            }
        } else {
            $guest = Session::get('checkout.guest');
            if (! $guest) {
                return Redirect::route('checkout.guest');
            }
        }

        return view('checkout.summary', [
            'type' => $type,
            'cart' => $cart,
            'total' => $total,
            'customer' => $customer,
            'guest' => $guest,
        ]);
    }

    public function confirm(Request $request): RedirectResponse
    {
        if (!$this->hasCartItems()) {
            return Redirect::route('categories.index');
        }

        $type = Session::get('checkout.process_type');
        $cart = collect(Session::get('cart', []));
        if ($cart->isEmpty() || ! $type) {
            return Redirect::route('checkout.index');
        }

        $orderData = [
            'total' => $cart->sum('total'),
            'status' => 'confirmed',
            'metadata' => [
                'process_type' => $type,
            ],
        ];

        if ($type === 'registered') {
            $customer = Customer::find(Session::get('checkout.customer_id'));
            if (! $customer) {
                return Redirect::route('checkout.registered');
            }
            $orderData['customer_id'] = $customer->id;
            $orderData['shipping_address'] = $customer->address;
        } else {
            $guest = Session::get('checkout.guest');
            if (! $guest) {
                return Redirect::route('checkout.guest');
            }
            $orderData['guest_email'] = $guest['email'];
            $orderData['guest_address'] = $guest['address'];
            $orderData['shipping_address'] = $guest['address'];
        }

        $order = Order::create($orderData);

        foreach ($cart as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['product_id'],
                'product_name' => $item['name'],
                'unit_price' => $item['price'],
                'quantity' => $item['quantity'],
                'total' => $item['total'],
            ]);
        }

        Session::forget(['cart', 'checkout.process_type', 'checkout.customer_id', 'checkout.guest']);

        return Redirect::route('checkout.completed', $order);
    }

    public function completed(Order $order): View
    {
        $order->load('items');

        return view('checkout.completed', ['order' => $order]);
    }

    protected function hasCartItems(): bool
    {
        return ! empty(Session::get('cart', []));
    }
}
