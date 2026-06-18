<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Address;
use App\Models\Category;
use App\Models\SubCategory;
use App\Models\Brand;
use App\Models\TeaType;
use App\Models\SpiceType;
use App\Models\Product;
use App\Models\Banner;
use App\Models\Setting;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Clear existing data to avoid unique duplicate key errors
        \Illuminate\Support\Facades\Schema::disableForeignKeyConstraints();
        Order::truncate();
        OrderItem::truncate();
        Product::truncate();
        SubCategory::truncate();
        Category::truncate();
        Brand::truncate();
        TeaType::truncate();
        SpiceType::truncate();
        Banner::truncate();
        Setting::truncate();
        Address::truncate();
        User::truncate();
        \Illuminate\Support\Facades\Schema::enableForeignKeyConstraints();

        // 2. Users Seeding
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@freshcart.com',
            'password' => bcrypt('admin123'),
            'is_admin' => true,
            'role' => 'admin',
        ]);

        $customer = User::create([
            'name' => 'Rahul Sharma',
            'email' => 'rahul@example.com',
            'password' => bcrypt('password'),
            'is_admin' => false,
        ]);

        // 3. Address Seeding
        $address = Address::create([
            'user_id' => $customer->id,
            'full_name' => 'Rahul Sharma',
            'phone' => '9876543210',
            'address_line_1' => 'Flat 202, Green Meadows',
            'address_line_2' => 'Link Road, Andheri West',
            'city' => 'Mumbai',
            'state' => 'Maharashtra',
            'country' => 'India',
            'postal_code' => '400053',
        ]);

        // 4. Categories Seeding
        $catTea = Category::create([
            'name' => 'Tea & Beverages',
            'slug' => 'tea-beverages',
            'description' => 'Premium tea blends from Darjeeling and Assam gardens.',
            'status' => true,
        ]);

        $catSpice = Category::create([
            'name' => 'Spices & Masalas',
            'slug' => 'spices-masalas',
            'description' => '100% natural hand-ground masalas and raw spices.',
            'status' => true,
        ]);

        $catOil = Category::create([
            'name' => 'Oils & Ghee',
            'slug' => 'oils-ghee',
            'description' => 'Cold pressed wood-pressed mustard, coconut and groundnut oils.',
            'status' => true,
        ]);

        // 5. Subcategories Seeding
        $subChai = SubCategory::create([
            'category_id' => $catTea->id,
            'name' => 'CTC Chai',
            'slug' => 'ctc-chai',
            'description' => 'Granular black teas perfect for daily milk chai.',
            'status' => true,
        ]);

        $subGroundSpices = SubCategory::create([
            'category_id' => $catSpice->id,
            'name' => 'Ground Masalas',
            'slug' => 'ground-masalas',
            'description' => 'Finely powdered turmeric, coriander and red chili powders.',
            'status' => true,
        ]);

        $subColdPressed = SubCategory::create([
            'category_id' => $catOil->id,
            'name' => 'Cold Pressed Oils',
            'slug' => 'cold-pressed-oils',
            'description' => 'Pure unrefined wood-pressed edible oils.',
            'status' => true,
        ]);

        // 6. Brands Seeding
        $brandAbhi = Brand::create([
            'name' => 'Abhinandan',
            'slug' => 'abhinandan',
            'description' => 'Abhinandan Brand CTC tea and cold pressed oils.',
            'status' => true,
        ]);

        $brandOldTouch = Brand::create([
            'name' => 'Old Touch',
            'slug' => 'old-touch',
            'description' => 'Old Touch traditional hand-ground pure masalas.',
            'status' => true,
        ]);

        // 7. TeaTypes Seeding
        $teaCTC = TeaType::create(['name' => 'CTC Tea', 'slug' => 'ctc-tea']);
        $teaGreen = TeaType::create(['name' => 'Green Tea', 'slug' => 'green-tea']);

        // 8. SpiceTypes Seeding
        $spiceGround = SpiceType::create(['name' => 'Ground Spices', 'slug' => 'ground-spices']);
        $spiceWhole = SpiceType::create(['name' => 'Whole Spices', 'slug' => 'whole-spices']);

        // 9. Products Seeding
        $prodChai = Product::create([
            'category_id' => $catTea->id,
            'sub_category_id' => $subChai->id,
            'brand_id' => $brandAbhi->id,
            'tea_type_id' => $teaCTC->id,
            'name' => 'Abhinandan Gold Chai 250g',
            'slug' => 'abhinandan-gold-chai-250g',
            'sku' => 'ABC-CTC-250',
            'short_description' => 'Premium CTC tea with rich golden liquor and strong taste.',
            'description' => 'Experience the authentic taste of Indian milk chai with Abhinandan Gold. Sourced directly from Assam gardens, it provides a strong color and refreshing aroma to start your day.',
            'price' => 150.00,
            'sale_price' => 130.00,
            'stock' => 120,
            'weight' => 250.00,
            'is_featured' => true,
            'status' => true,
        ]);

        $prodTurmeric = Product::create([
            'category_id' => $catSpice->id,
            'sub_category_id' => $subGroundSpices->id,
            'brand_id' => $brandOldTouch->id,
            'spice_type_id' => $spiceGround->id,
            'name' => 'Old Touch Ground Turmeric 100g',
            'slug' => 'old-touch-ground-turmeric-100g',
            'sku' => 'OTC-TUR-100',
            'short_description' => 'Hand-ground high-curcumin pure turmeric powder.',
            'description' => 'Old Touch Turmeric is prepared using traditional low-temperature grinding to retain its natural oils, flavor, and high curcumin content. Free from fillers or artificial yellow dyes.',
            'price' => 60.00,
            'sale_price' => 50.00,
            'stock' => 80,
            'weight' => 100.00,
            'is_featured' => true,
            'status' => true,
        ]);

        $prodMustard = Product::create([
            'category_id' => $catOil->id,
            'sub_category_id' => $subColdPressed->id,
            'brand_id' => $brandAbhi->id,
            'name' => 'Abhinandan Pure Mustard Oil 1L',
            'slug' => 'abhinandan-pure-mustard-oil-1l',
            'sku' => 'ABC-MST-1L',
            'short_description' => '100% pure cold-pressed wood-pressed yellow mustard oil.',
            'description' => 'Abhinandan Cold Pressed Mustard Oil is extracted from high-quality yellow mustard seeds using traditional wood expellers. It has a high smoke point, mild pungent taste, and zero chemical additives.',
            'price' => 220.00,
            'sale_price' => 195.00,
            'stock' => 45,
            'weight' => 1000.00,
            'is_featured' => true,
            'status' => true,
        ]);

        // 10. Banners Seeding
        Banner::create([
            'title' => 'Abhinandan Gold CTC Chai',
            'subtitle' => 'Premium Assam blend - Swaad Me Gold',
            'image' => 'banners/mock-banner-1.jpg',
            'link' => '#',
            'status' => true,
        ]);

        Banner::create([
            'title' => 'Old Touch Hand Ground Spices',
            'subtitle' => 'Unadulterated spices ground at low temperatures',
            'image' => 'banners/mock-banner-2.jpg',
            'link' => '#',
            'status' => true,
        ]);

        // 11. Settings Seeding
        $settingData = [
            'store_name' => 'Abhinandan Chai & Spices',
            'store_email' => 'support@abhinandan.com',
            'store_phone' => '+91 98765 43210',
            'store_address' => 'Plot No. 12, Link Road, Mumbai, Maharashtra - 400053',
            'currency' => '₹',
            'shipping_charge' => '50.00',
            'tax_percentage' => '18.00',
            'meta_description' => 'Abhinandan Brand offers premium CTC gold chai, traditional Old Touch hand-ground pure masalas, and unrefined wood-pressed cold pressed oils.'
        ];

        foreach ($settingData as $key => $value) {
            Setting::create(['key' => $key, 'value' => $value]);
        }

        // 12. Orders Seeding
        // Order 1 - Paid and Delivered
        $order1 = Order::create([
            'user_id' => $customer->id,
            'address_id' => $address->id,
            'order_number' => 'ORD-' . date('Ymd') . '-1001',
            'subtotal' => 360.00, // 2 Chai (260) + 2 Turmeric (100)
            'discount' => 0.00,
            'shipping_charge' => 50.00,
            'total_amount' => 410.00,
            'payment_status' => 'paid',
            'status' => 'delivered',
            'created_at' => now()->subDays(10),
        ]);

        \App\Models\ShippingAddress::create([
            'order_id' => $order1->id,
            'name' => $address->full_name,
            'phone' => $address->phone,
            'email' => $customer->email,
            'address_line_1' => $address->address_line_1,
            'address_line_2' => $address->address_line_2,
            'city' => $address->city,
            'state' => $address->state,
            'country' => $address->country,
            'postal_code' => $address->postal_code,
        ]);

        \App\Models\BillingAddress::create([
            'order_id' => $order1->id,
            'name' => $address->full_name,
            'phone' => $address->phone,
            'email' => $customer->email,
            'address_line_1' => $address->address_line_1,
            'address_line_2' => $address->address_line_2,
            'city' => $address->city,
            'state' => $address->state,
            'country' => $address->country,
            'postal_code' => $address->postal_code,
        ]);

        OrderItem::create([
            'order_id' => $order1->id,
            'product_id' => $prodChai->id,
            'quantity' => 2,
            'price' => 130.00,
        ]);

        OrderItem::create([
            'order_id' => $order1->id,
            'product_id' => $prodTurmeric->id,
            'quantity' => 2,
            'price' => 50.00,
        ]);

        // Order 2 - Pending payment and pending delivery
        $order2 = Order::create([
            'user_id' => $customer->id,
            'address_id' => $address->id,
            'order_number' => 'ORD-' . date('Ymd') . '-1002',
            'subtotal' => 195.00, // 1 Mustard Oil
            'discount' => 15.00,
            'shipping_charge' => 50.00,
            'total_amount' => 230.00,
            'payment_status' => 'pending',
            'status' => 'pending',
            'created_at' => now()->subDays(2),
        ]);

        \App\Models\ShippingAddress::create([
            'order_id' => $order2->id,
            'name' => $address->full_name,
            'phone' => $address->phone,
            'email' => $customer->email,
            'address_line_1' => $address->address_line_1,
            'address_line_2' => $address->address_line_2,
            'city' => $address->city,
            'state' => $address->state,
            'country' => $address->country,
            'postal_code' => $address->postal_code,
        ]);

        \App\Models\BillingAddress::create([
            'order_id' => $order2->id,
            'name' => $address->full_name,
            'phone' => $address->phone,
            'email' => $customer->email,
            'address_line_1' => $address->address_line_1,
            'address_line_2' => $address->address_line_2,
            'city' => $address->city,
            'state' => $address->state,
            'country' => $address->country,
            'postal_code' => $address->postal_code,
        ]);

        OrderItem::create([
            'order_id' => $order2->id,
            'product_id' => $prodMustard->id,
            'quantity' => 1,
            'price' => 195.00,
        ]);
    }
}
