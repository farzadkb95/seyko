<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\SmsService;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    private const RULES = [
        'site_name' => ['required', 'string', 'max:60'],
        'tagline' => ['nullable', 'string', 'max:200'],
        'about' => ['nullable', 'string', 'max:2000'],
        'phone' => ['nullable', 'string', 'max:30'],
        'email' => ['nullable', 'email', 'max:100'],
        'instagram' => ['nullable', 'string', 'max:60'],
        'address' => ['nullable', 'string', 'max:300'],
        'shipping_cost' => ['nullable', 'integer', 'min:0'],
        'free_shipping_over' => ['nullable', 'integer', 'min:0'],
        'wholesale_min_order' => ['nullable', 'integer', 'min:0'],
        'bank_owner' => ['nullable', 'string', 'max:100'],
        'bank_card' => ['nullable', 'string', 'max:30'],
        'bank_sheba' => ['nullable', 'string', 'max:40'],
        // Payment gateways
        'zarinpal_enabled' => ['nullable', 'in:0,1'],
        'zarinpal_merchant' => ['nullable', 'string', 'max:60'],
        'zarinpal_sandbox' => ['nullable', 'in:0,1'],
        'zibal_enabled' => ['nullable', 'in:0,1'],
        'zibal_merchant' => ['nullable', 'string', 'max:60'],
        'transfer_for_all' => ['nullable', 'in:0,1'],
        // Customer club
        'club_enabled' => ['nullable', 'in:0,1'],
        'points_earn_per' => ['nullable', 'integer', 'min:1'],
        'point_value' => ['nullable', 'integer', 'min:1'],
        'points_min_redeem' => ['nullable', 'integer', 'min:0'],
        'points_max_percent' => ['nullable', 'integer', 'between:0,100'],
        // UX
        'announcement' => ['nullable', 'string', 'max:200'],
        'support_telegram' => ['nullable', 'string', 'max:60'],
        'support_whatsapp' => ['nullable', 'string', 'max:20'],
        // IPPanel SMS
        'sms_enabled' => ['nullable', 'in:0,1'],
        'sms_api_key' => ['nullable', 'string', 'max:500'],
        'sms_sender' => ['nullable', 'string', 'max:20'],
        'sms_admin_mobile' => ['nullable', 'regex:/^09\d{9}$/'],
        'pattern_otp' => ['nullable', 'string', 'max:60'],
        'pattern_order_placed' => ['nullable', 'string', 'max:60'],
        'pattern_order_paid' => ['nullable', 'string', 'max:60'],
        'pattern_order_shipped' => ['nullable', 'string', 'max:60'],
        'pattern_wholesale_approved' => ['nullable', 'string', 'max:60'],
        'pattern_admin_new_order' => ['nullable', 'string', 'max:60'],
        'pattern_back_in_stock' => ['nullable', 'string', 'max:60'],
        // Opt-in abandoned-cart SMS reminders
        'cart_reminders_enabled' => ['nullable', 'in:0,1'],
        'cart_reminder_hours' => ['nullable', 'integer', 'between:1,168'],
        'pattern_cart_reminder' => ['nullable', 'string', 'max:60'],
    ];

    public function edit()
    {
        $values = collect(array_keys(self::RULES))->mapWithKeys(fn ($k) => [$k => Setting::get($k)]);
        $values['sms_api_key'] = null; // never echo the secret back into the page

        return view('admin.settings.edit', [
            's' => $values,
            'hasApiKey' => (bool) (Setting::get('sms_api_key') ?: config('ippanel.api_key')),
        ]);
    }

    public function update(Request $request)
    {
        foreach (['shipping_cost', 'free_shipping_over', 'wholesale_min_order'] as $f) {
            $request->merge([$f => fa_to_en($request->input($f))]);
        }
        $request->merge([
            'sms_enabled' => $request->boolean('sms_enabled') ? '1' : '0',
            'cart_reminders_enabled' => $request->boolean('cart_reminders_enabled') ? '1' : '0',
            'zarinpal_enabled' => $request->boolean('zarinpal_enabled') ? '1' : '0',
            'zarinpal_sandbox' => $request->boolean('zarinpal_sandbox') ? '1' : '0',
            'zibal_enabled' => $request->boolean('zibal_enabled') ? '1' : '0',
            'transfer_for_all' => $request->boolean('transfer_for_all') ? '1' : '0',
            'club_enabled' => $request->boolean('club_enabled') ? '1' : '0',
            'points_earn_per' => fa_to_en($request->input('points_earn_per')),
            'point_value' => fa_to_en($request->input('point_value')),
            'points_min_redeem' => fa_to_en($request->input('points_min_redeem')),
            'points_max_percent' => fa_to_en($request->input('points_max_percent')),
            'cart_reminder_hours' => fa_to_en($request->input('cart_reminder_hours')),
            'support_whatsapp' => fa_to_en($request->input('support_whatsapp')),
            'sms_admin_mobile' => fa_to_en($request->input('sms_admin_mobile')),
        ]);
        $data = $request->validate(self::RULES);
        if (empty($data['sms_api_key'])) {
            unset($data['sms_api_key']); // blank field = keep the saved key
        }
        Setting::putMany($data);

        return back()->with('success', 'تنظیمات ذخیره شد.');
    }

    /** Sends the OTP pattern with code 12345 so the admin can check the IPPanel setup. */
    public function testSms(Request $request, SmsService $sms)
    {
        $request->merge(['test_mobile' => fa_to_en($request->test_mobile)]);
        $mobile = $request->validate(['test_mobile' => ['required', 'regex:/^09\d{9}$/']])['test_mobile'];

        if (! $sms->enabled()) {
            return back()->with('error', 'پیامک غیرفعال است یا کلید API / شماره فرستنده ثبت نشده.');
        }
        $ok = $sms->sendPattern($mobile, Setting::get('pattern_otp'), ['code' => '12345'], 'test');

        return back()->with($ok ? 'success' : 'error', $ok
            ? 'پیامک آزمایشی فرستاده شد.'
            : 'ارسال ناموفق بود؛ پاسخ IPPanel را در صفحه‌ی «گزارش پیامک‌ها» ببینید.');
    }
}
