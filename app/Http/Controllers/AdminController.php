<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;

class AdminController extends Controller
{
    public function showLoginForm(): View
    {
        return view('admin.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (! Auth::guard('admin')->attempt($credentials)) {
            return Redirect::back()->withErrors([
                'email' => 'Las credenciales proporcionadas no son válidas.',
            ])->withInput();
        }

        $request->session()->regenerate();

        return Redirect::route('admin.orders.index');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('admin')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::route('admin.login');
    }

    public function orders(): View
    {
        $orders = Order::query()
            ->with(['items', 'customer'])
            ->latest()
            ->paginate(15);

        return view('admin.orders', compact('orders'));
    }

    public function order(Order $order): View
    {
        $order->load(['items.product', 'customer']);

        return view('admin.order-detail', compact('order'));
    }
}
