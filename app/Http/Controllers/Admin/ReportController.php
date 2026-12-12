<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    private function range(Request $request): array
    {
        $request->merge([
            'from' => $request->input('from') ?: today()->subDays(29)->toDateString(),
            'to' => $request->input('to') ?: today()->toDateString(),
        ]);
        $validated = $request->validate([
            'from' => ['required', 'date_format:Y-m-d'],
            'to' => ['required', 'date_format:Y-m-d', 'after_or_equal:from'],
        ]);

        $from = CarbonImmutable::parse($validated['from'])->startOfDay();
        $to = CarbonImmutable::parse($validated['to'])->endOfDay();

        if ($from->diffInDays($to) > 366) {
            abort(422, 'بازه‌ی گزارش نمی‌تواند بیشتر از یک سال باشد.');
        }

        return [$from, $to];
    }

    public function index(Request $request)
    {
        [$from, $to] = $this->range($request);
        $paid = Order::query()->where('payment_status', 'paid')->whereBetween('paid_at', [$from, $to]);

        $daily = DB::table('orders')
            ->selectRaw('DATE(paid_at) as day, COUNT(*) as order_count, SUM(total) as revenue')
            ->where('payment_status', 'paid')
            ->whereBetween('paid_at', [$from, $to])
            ->groupByRaw('DATE(paid_at)')
            ->orderBy('day')
            ->get()
            ->keyBy('day');

        $days = collect();
        for ($day = $from->startOfDay(); $day->lte($to->startOfDay()); $day = $day->addDay()) {
            $row = $daily->get($day->toDateString());
            $days->push((object) [
                'day' => $day,
                'orders' => (int) ($row->order_count ?? 0),
                'revenue' => (int) ($row->revenue ?? 0),
            ]);
        }

        $segments = (clone $paid)
            ->selectRaw('customer_type, COUNT(*) as order_count, SUM(total) as revenue')
            ->groupBy('customer_type')->get()->keyBy('customer_type');

        $bestSellers = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.payment_status', 'paid')
            ->whereBetween('orders.paid_at', [$from, $to])
            ->selectRaw('order_items.product_name, SUM(order_items.quantity) as units, SUM(order_items.total) as revenue')
            ->groupBy('order_items.product_name')
            ->orderByDesc('units')->limit(10)->get();

        return view('admin.reports.index', [
            'from' => $from,
            'to' => $to,
            'days' => $days,
            'bestSellers' => $bestSellers,
            'segments' => $segments,
            'summary' => [
                'orders' => (clone $paid)->count(),
                'revenue' => (int) (clone $paid)->sum('total'),
                'average' => (clone $paid)->count() ? (int) round((clone $paid)->avg('total')) : 0,
                'retail_orders' => (int) ($segments['retail']->order_count ?? 0),
                'wholesale_orders' => (int) ($segments['wholesale']->order_count ?? 0),
            ],
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        [$from, $to] = $this->range($request);
        $orders = Order::query()
            ->where('payment_status', 'paid')
            ->whereBetween('paid_at', [$from, $to])
            ->orderBy('paid_at')
            ->cursor();

        return response()->streamDownload(function () use ($orders) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // Excel-friendly UTF-8 BOM for Persian text.
            fputcsv($out, ['شماره سفارش', 'تاریخ پرداخت', 'نام گیرنده', 'موبایل', 'نوع مشتری', 'روش پرداخت', 'مبلغ کل', 'هزینه ارسال']);
            foreach ($orders as $order) {
                fputcsv($out, [
                    $order->number,
                    $order->paid_at?->format('Y-m-d H:i:s'),
                    $order->receiver_name,
                    $order->receiver_mobile,
                    $order->customer_type === 'wholesale' ? 'عمده' : 'خرده',
                    $order->payment_method,
                    $order->total,
                    $order->shipping,
                ]);
            }
            fclose($out);
        }, 'siko-sales-'.$from->format('Ymd').'-'.$to->format('Ymd').'.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
