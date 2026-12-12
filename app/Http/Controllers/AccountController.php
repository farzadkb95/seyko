<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\AbandonedCartService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AccountController extends Controller
{
    public function index(Request $request)
    {
        return view('front.account.index', [
            'user' => $request->user(),
            'orders' => $request->user()->orders()->latest()->paginate(10),
        ]);
    }

    public function updateProfile(Request $request, AbandonedCartService $abandonedCarts)
    {
        $user = $request->user();
        $request->merge([
            'postal_code' => fa_to_en($request->postal_code),
            'cart_reminders' => $request->boolean('cart_reminders'),
        ]);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:150', Rule::unique('users')->ignore($user->id)],
            'province' => ['nullable', Rule::in(config('iran.provinces'))],
            'city' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string', 'max:500'],
            'postal_code' => ['nullable', 'digits:10'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'cart_reminders' => ['required', 'boolean'],
        ]);
        if (empty($data['password'])) {
            unset($data['password']);
        }
        $user->update($data);
        if (! $user->cart_reminders) {
            $abandonedCarts->forget($user);
        }

        return back()->with('success', 'اطلاعات حساب ذخیره شد.');
    }

    public function requestWholesale(Request $request)
    {
        $user = $request->user();
        if (in_array($user->wholesale_status, ['pending', 'approved'])) {
            return back();
        }
        $data = $request->validate([
            'company_name' => ['required', 'string', 'max:150'],
            'national_id' => ['nullable', 'string', 'max:20'],
        ]);
        $user->forceFill($data + ['wholesale_status' => 'pending'])->save();

        return back()->with('success', 'درخواست همکاری ثبت شد و به‌زودی بررسی می‌شود.');
    }

    public function club(Request $request, \App\Services\LoyaltyService $loyalty)
    {
        return view('front.account.club', [
            'user' => $request->user(),
            'transactions' => $request->user()->pointTransactions()->with('order:id,number')->paginate(15),
            'loyalty' => $loyalty,
        ]);
    }

    public function showOrder(Request $request, Order $order)
    {
        abort_unless($order->user_id === $request->user()->id, 404);

        return view('front.account.order', ['order' => $order->load('items.product')]);
    }
}
