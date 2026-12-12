<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(AdminAccountSeeder::class);

        Setting::putMany([
            'site_name' => 'سیکو',
            'tagline' => 'جذاب‌ترین لوازم تحریر فانتزی و باکیفیت رو می‌تونی از اینجا تهیه کنی',
            'about' => "توی اوج کرونا، سیکو متولد شد\nتا بذر شادی رو توی دلتون بکاره.\nسیکو دنبال اینه براتون شادی بسازه و شما رو خوشحال کنه.\nبهتون انگیزه بده که میشه با چیزهای کوچیک هم کلی خوشحال شد و لذت برد.",
            'shipping_cost' => 60000,
            'free_shipping_over' => 1500000,
            'wholesale_min_order' => 5000000,
            'instagram' => '@siko',
            'sms_enabled' => '0', // turn on in Admin › Settings after entering IPPanel details
            'cart_reminders_enabled' => '0', // customer consent + SMS pattern are also required
            'cart_reminder_hours' => 4,
            'zarinpal_enabled' => '1',
            'zarinpal_sandbox' => '1', // switch off in Admin › Settings when going live
            'zibal_enabled' => '0',
            'zibal_merchant' => 'zibal', // Zibal's test merchant
            'club_enabled' => '1',
            'points_earn_per' => 10000,   // 1 point per 10,000 Toman
            'point_value' => 100,         // 1 point = 100 Toman discount
            'points_min_redeem' => 100,
            'points_max_percent' => 50,
            'announcement' => 'ارسال رایگان برای خریدهای بالای ۱٬۵۰۰٬۰۰۰ تومان 🎀',
        ]);

        $names = ['دفتر و دفترچه', 'خودکار و روان‌نویس', 'استیکر', 'جامدادی', 'لوازم رومیزی', 'ست‌های کادویی'];
        $cats = collect($names)->map(fn ($n, $i) => Category::updateOrCreate(['slug' => fa_slug($n)], ['name' => $n, 'sort' => $i, 'is_active' => true]));

        // Sample products (no images → cute placeholder). Delete them from the admin panel anytime.
        $samples = [
            ['دفترچه خرس کوچولو', 0, 185000, 159000, 120000, 12],
            ['دفتر سیمی طرح ابر', 0, 245000, null, 175000, 10],
            ['خودکار ژله‌ای ۶ رنگ', 1, 95000, null, 62000, 24],
            ['روان‌نویس پاستلی', 1, 78000, 69000, 50000, 24],
            ['استیکر شیشه‌ای گربه‌ها', 2, 45000, null, 28000, 50],
            ['جامدادی پولیشی خرگوش', 3, 320000, 279000, 230000, 6],
            ['استند موبایل طرح هلو', 4, 210000, null, 150000, 10],
            ['ست کادویی شادی', 5, 690000, 590000, 480000, 4],
        ];
        foreach ($samples as $i => [$name, $cat, $price, $sale, $wholesale, $minQty]) {
            Product::updateOrCreate(['slug' => fa_slug($name)], [
                'category_id' => $cats[$cat]->id, 'name' => $name,
                // SQL Server permits only one NULL in a regular unique index, so
                // every demo product needs its own concrete SKU.
                'sku' => 'SEYCO-DEMO-'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT),
                'short_description' => 'یکی از محصولات دوست‌داشتنی سیکو.',
                'price' => $price, 'sale_price' => $sale, 'wholesale_price' => $wholesale, 'min_wholesale_qty' => $minQty,
                'stock' => 40, 'is_active' => true, 'is_featured' => $i < 4,
            ]);
        }

        // Demo: colour variants (separate stock) on the pencil case…
        if ($case = Product::where('slug', fa_slug('جامدادی پولیشی خرگوش'))->first()) {
            foreach ([['صورتی', '#ff9ec4', 15], ['سفید', '#ffffff', 10], ['یاسی', '#c9a7ff', 0]] as $i => [$name, $color, $stock]) {
                $case->variants()->updateOrCreate(['name' => $name], ['color' => $color, 'stock' => $stock, 'sort' => $i, 'is_active' => true]);
            }
            $case->syncStockFromVariants();
        }
        // …and wholesale tiers on the gel pens: 50+ and 100+ are cheaper per unit
        if ($pen = Product::where('slug', fa_slug('خودکار ژله‌ای ۶ رنگ'))->first()) {
            foreach ([[50, 58000], [100, 54000]] as [$qty, $price]) {
                $pen->priceTiers()->updateOrCreate(['min_qty' => $qty], ['unit_price' => $price]);
            }
        }
    }
}
