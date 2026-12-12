<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SmsLog extends Model
{
    protected $fillable = ['mobile', 'event', 'pattern', 'params', 'status', 'response'];

    protected $casts = ['params' => 'array'];

    public const EVENTS = [
        'otp' => 'کد ورود', 'order_placed' => 'ثبت سفارش', 'order_paid' => 'پرداخت سفارش',
        'order_shipped' => 'ارسال سفارش', 'wholesale_approved' => 'تأیید همکاری',
        'admin_new_order' => 'سفارش جدید (مدیر)', 'back_in_stock' => 'موجود شدن کالا', 'test' => 'پیامک آزمایشی',
    ];
}
