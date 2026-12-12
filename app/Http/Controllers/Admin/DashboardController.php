<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\SmsLog;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'stats' => [
                'today_orders' => Order::whereDate('created_at', today())->count(),
                'revenue_30' => Order::where('payment_status', 'paid')->where('paid_at', '>=', now()->subDays(30))->sum('total'),
                'to_prepare' => Order::where('status', 'processing')->count(),
                'wholesale_requests' => User::where('wholesale_status', 'pending')->count(),
            ],
            'pendingReviews' => Review::where('is_approved', false)->count(),
            'failedSms' => SmsLog::where('status', 'failed')->where('created_at', '>=', now()->subDay())->count(),
            'latestOrders' => Order::latest()->take(8)->get(),
            'lowStock' => Product::where('stock', '<=', 5)->orderBy('stock')->take(8)->get(),
        ]);
    }
}
