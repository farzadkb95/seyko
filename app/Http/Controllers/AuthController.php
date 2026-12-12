<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('front.auth.login');
    }

    public function login(Request $request)
    {
        $request->merge(['mobile' => fa_to_en($request->mobile)]);
        $credentials = $request->validate([
            'mobile' => ['required', 'regex:/^09\d{9}$/'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors(['mobile' => 'شماره موبایل یا رمز عبور درست نیست.'])->onlyInput('mobile');
        }
        $request->session()->regenerate(); // prevent session fixation

        return redirect()->intended(Auth::user()->isAdmin() ? route('admin.dashboard') : route('account.index'));
    }

    public function showRegister(Request $request)
    {
        return view('front.auth.register', ['wholesale' => $request->boolean('wholesale')]);
    }

    public function register(Request $request)
    {
        $request->merge(['mobile' => fa_to_en($request->mobile), 'national_id' => fa_to_en($request->national_id)]);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'mobile' => ['required', 'regex:/^09\d{9}$/', 'unique:users,mobile'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'wholesale' => ['nullable', 'boolean'],
            'company_name' => ['required_if:wholesale,1', 'nullable', 'string', 'max:150'],
            'national_id' => ['nullable', 'string', 'max:20'],
        ]);

        $user = User::create($data);
        if ($request->boolean('wholesale')) {
            $user->forceFill(['wholesale_status' => 'pending'])->save();
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('account.index')->with('success', $user->wholesale_status === 'pending'
            ? 'حساب شما ساخته شد. درخواست همکاری عمده بعد از بررسی تأیید می‌شود.'
            : 'به سیکو خوش اومدی!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
