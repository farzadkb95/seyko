<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\LoyaltyService;
use App\Services\ShopNotifier;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::where('role', 'customer')
            ->when($request->wholesale, fn ($q, $w) => $q->where('wholesale_status', $w))
            ->when($request->q, fn ($q, $s) => $q->where(fn ($w) => $w
                ->where('name', 'like', "%{$s}%")
                ->orWhere('mobile', 'like', '%'.fa_to_en($s).'%')
                ->orWhere('company_name', 'like', "%{$s}%")))
            ->withCount('orders')
            ->orderByRaw("wholesale_status = 'pending' desc")->latest()
            ->paginate(20)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    /** Add (+) or remove (−) club points by hand, with a note for the customer's history. */
    public function points(Request $request, User $user, LoyaltyService $loyalty)
    {
        $request->merge(['points' => fa_to_en($request->points)]);
        $data = $request->validate([
            'points' => ['required', 'integer', 'not_in:0', 'between:-1000000,1000000'],
            'note' => ['nullable', 'string', 'max:150'],
        ]);
        $loyalty->adjust($user, (int) $data['points'], $data['note'] ?? 'تغییر توسط مدیر');

        return back()->with('success', 'امتیاز «'.$user->name.'» به '.fa_num($user->fresh()->points).' رسید.');
    }

    public function wholesale(Request $request, User $user, ShopNotifier $notifier)
    {
        $data = $request->validate(['status' => ['required', Rule::in(['approved', 'rejected', 'none'])]]);
        $wasApproved = $user->isWholesale();
        $user->forceFill(['wholesale_status' => $data['status']])->save();
        if (! $wasApproved && $user->isWholesale()) {
            $notifier->wholesaleApproved($user);
        }

        return back()->with('success', 'وضعیت همکاری «'.$user->name.'» به‌روزرسانی شد.');
    }
}
