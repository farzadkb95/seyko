<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\ShopNotifier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/** Login / sign-up with a one-time SMS code (IPPanel pattern). Also works as "forgot password". */
class OtpController extends Controller
{
    private const TTL_MINUTES = 2;
    private const MAX_TRIES = 5;

    public function send(Request $request, ShopNotifier $notifier)
    {
        $request->merge(['mobile' => fa_to_en($request->mobile)]);
        $mobile = $request->validate(['mobile' => ['required', 'regex:/^09\d{9}$/']])['mobile'];

        if (Cache::has("otp:{$mobile}:cooldown")) {
            session(['otp_mobile' => $mobile]);

            return redirect()->route('otp.form')->with('error', 'کد قبلاً فرستاده شده؛ یک دقیقه بعد می‌توانید دوباره درخواست دهید.');
        }

        $code = (string) random_int(10000, 99999);
        $expires = now()->addMinutes(self::TTL_MINUTES);
        Cache::put("otp:{$mobile}", ['hash' => Hash::make($code), 'tries' => 0, 'expires' => $expires], $expires);
        Cache::put("otp:{$mobile}:cooldown", true, now()->addSeconds(60));

        if (! $notifier->otp($mobile, $code) && ! app()->isLocal()) {
            return back()->withErrors(['mobile' => 'ارسال پیامک ممکن نشد. لطفاً با رمز عبور وارد شوید یا کمی بعد تلاش کنید.']);
        }
        session(['otp_mobile' => $mobile]);

        return redirect()->route('otp.form')->with('success', 'کد ورود به '.fa_num($mobile).' پیامک شد.');
    }

    public function form()
    {
        $mobile = session('otp_mobile');
        if (! $mobile) {
            return redirect()->route('login');
        }

        return view('front.auth.otp', ['mobile' => $mobile, 'isNew' => ! User::where('mobile', $mobile)->exists()]);
    }

    public function verify(Request $request)
    {
        $mobile = session('otp_mobile');
        if (! $mobile) {
            return redirect()->route('login');
        }
        $isNew = ! User::where('mobile', $mobile)->exists();
        $request->merge(['code' => fa_to_en($request->code)]);
        $request->validate([
            'code' => ['required', 'digits:5'],
            'name' => [$isNew ? 'required' : 'nullable', 'string', 'max:100'],
        ]);

        $key = "otp:{$mobile}";
        $otp = Cache::get($key);
        if (! $otp) {
            return back()->withErrors(['code' => 'کد منقضی شده است؛ دوباره درخواست کد بدهید.']);
        }
        if ($otp['tries'] >= self::MAX_TRIES) {
            Cache::forget($key);

            return redirect()->route('login')->withErrors(['mobile' => 'تعداد تلاش‌ها زیاد بود. دوباره کد بگیرید.']);
        }
        if (! Hash::check($request->code, $otp['hash'])) {
            $otp['tries']++;
            Cache::put($key, $otp, $otp['expires']); // keep the original expiry

            return back()->withErrors(['code' => 'کد وارد شده درست نیست.'])->withInput();
        }

        Cache::forget($key);
        session()->forget('otp_mobile');

        $user = User::firstOrCreate(['mobile' => $mobile], ['name' => $request->name, 'password' => Str::random(40)]);
        Auth::login($user, true);
        $request->session()->regenerate();

        return redirect()->intended($user->isAdmin() ? route('admin.dashboard') : route('account.index'))
            ->with('success', $isNew ? 'به سیکو خوش اومدی!' : 'خوش برگشتی!');
    }
}
