<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\LoyaltyService;
use App\Services\ShopNotifier;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::query()
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->when($request->type, fn ($q, $t) => $q->where('customer_type', $t))
            ->when($request->q, fn ($q, $s) => $q->where(fn ($w) => $w
                ->where('number', 'like', "%{$s}%")
                ->orWhere('receiver_mobile', 'like', '%'.fa_to_en($s).'%')
                ->orWhere('receiver_name', 'like', "%{$s}%")))
            ->latest()->paginate(20)->withQueryString();

        return view('admin.orders.index', [
            'orders' => $orders,
            'counts' => Order::selectRaw('status, count(*) as c')->groupBy('status')->pluck('c', 'status'),
        ]);
    }

    public function show(Order $order)
    {
        return view('admin.orders.show', ['order' => $order->load('items.product', 'user')]);
    }

    public function update(Request $request, Order $order, ShopNotifier $notifier, LoyaltyService $loyalty)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(Order::STATUSES))],
            'payment_status' => ['required', Rule::in(array_keys(Order::PAYMENT_STATUSES))],
            'tracking_code' => ['nullable', 'string', 'max:100'],
        ]);

        // A cancelled order already returned its stock — don't let it come back to life
        if ($order->status === 'cancelled' && $data['status'] !== 'cancelled') {
            return back()->withErrors(['status' => 'سفارش لغوشده را نمی‌توان دوباره فعال کرد؛ یک سفارش جدید ثبت کنید.']);
        }
        if ($data['status'] === 'cancelled') {
            $order->cancel(); // restores stock
        }
        if ($data['payment_status'] === 'paid' && ! $order->paid_at) {
            $data['paid_at'] = now(); // e.g. confirming a B2B bank transfer
        }
        $wasPaid = $order->isPaid();
        $oldStatus = $order->status;
        $order->update($data);

        // SMS the customer about what changed
        if (! $wasPaid && $order->isPaid()) {
            $loyalty->earn($order); // e.g. confirmed bank transfer
            $notifier->orderPaid($order);
        }
        if ($oldStatus !== 'shipped' && $order->status === 'shipped') {
            $notifier->orderShipped($order);
        }

        return back()->with('success', 'سفارش به‌روزرسانی شد.');
    }

    public function invoice(Order $order)
    {
        return view('admin.orders.invoice', ['order' => $order->load('items', 'user')]);
    }
}
