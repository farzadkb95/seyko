<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    public function index()
    {
        return view('admin.coupons.index', ['coupons' => Coupon::latest()->paginate(20)]);
    }

    public function store(Request $request)
    {
        $request->merge([
            'code' => mb_strtoupper(trim((string) $request->code)),
            'value' => fa_to_en($request->value),
            'min_total' => fa_to_en($request->min_total),
        ]);
        $data = $request->validate([
            'code' => ['required', 'alpha_dash', 'max:40', 'unique:coupons,code'],
            'type' => ['required', 'in:percent,fixed'],
            'value' => ['required', 'integer', 'min:1', $request->type === 'percent' ? 'max:100' : 'min:1'],
            'min_total' => ['nullable', 'integer', 'min:0'],
            'max_uses' => ['nullable', 'integer', 'min:1'],
            'days' => ['nullable', 'integer', 'min:1', 'max:365'], // validity in days: no date picker needed
        ]);

        Coupon::create([
            'code' => $data['code'], 'type' => $data['type'], 'value' => $data['value'],
            'min_total' => $data['min_total'] ?? 0, 'max_uses' => $data['max_uses'] ?? null,
            'expires_at' => ! empty($data['days']) ? now()->addDays((int) $data['days']) : null,
        ]);

        return back()->with('success', 'کد تخفیف ساخته شد.');
    }

    public function update(Coupon $coupon)
    {
        $coupon->update(['is_active' => ! $coupon->is_active]); // toggle on/off

        return back()->with('success', 'وضعیت کد تخفیف تغییر کرد.');
    }

    public function destroy(Coupon $coupon)
    {
        $coupon->delete();

        return back()->with('success', 'کد تخفیف حذف شد.');
    }
}
