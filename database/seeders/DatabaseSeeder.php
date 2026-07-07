<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\Banner;
use App\Models\Setting;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin User
        User::create([
            'name' => 'Admin',
            'email' => 'admin@barnastore.com',
            'password' => Hash::make('password'),
            'is_admin' => true,
            'phone' => '+1234567890',
            'address' => '123 Admin Street',
            'city' => 'New York',
        ]);

        // Demo Customer
        User::create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => Hash::make('password'),
            'is_admin' => false,
            'phone' => '+1987654321',
            'address' => '456 Customer Ave',
            'city' => 'Los Angeles',
        ]);

        // Categories
        $categories = [
            ['name' => 'Men\'s Clothes', 'description' => 'Premium clothing for men'],
            ['name' => 'Women\'s Clothes', 'description' => 'Stylish clothing for women'],
            ['name' => 'Men\'s Shoes', 'description' => 'Comfortable and stylish shoes for men'],
            ['name' => 'Women\'s Shoes', 'description' => 'Elegant shoes for women'],
            ['name' => 'Accessories', 'description' => 'Complete your look with our accessories'],
            ['name' => 'Kids', 'description' => 'Clothes and shoes for kids'],
        ];

        $categoryModels = [];
        foreach ($categories as $cat) {
            $categoryModels[] = Category::create($cat);
        }

        // Products
        $products = [
            ['category_id' => 1, 'name' => 'Classic Oxford Shirt', 'description' => 'A timeless oxford shirt perfect for any occasion. Made from premium cotton.', 'price' => 49.99, 'sale_price' => 39.99, 'stock' => 50, 'type' => 'clothes', 'size' => 'S, M, L, XL', 'is_featured' => true],
            ['category_id' => 1, 'name' => 'Slim Fit Denim Jeans', 'description' => 'Modern slim fit jeans with stretch for ultimate comfort.', 'price' => 79.99, 'stock' => 30, 'type' => 'clothes', 'size' => '28, 30, 32, 34, 36'],
            ['category_id' => 1, 'name' => 'Casual Polo Shirt', 'description' => 'Relaxed polo shirt for everyday wear. Soft and breathable fabric.', 'price' => 35.00, 'stock' => 45, 'type' => 'clothes', 'size' => 'S, M, L, XL', 'is_featured' => true],
            ['category_id' => 1, 'name' => 'Wool Blend Blazer', 'description' => 'Sophisticated blazer for formal occasions. Tailored fit.', 'price' => 199.99, 'sale_price' => 149.99, 'stock' => 15, 'type' => 'clothes', 'size' => 'M, L, XL'],

            ['category_id' => 2, 'name' => 'Floral Summer Dress', 'description' => 'Beautiful floral print dress perfect for summer days.', 'price' => 59.99, 'stock' => 40, 'type' => 'clothes', 'size' => 'XS, S, M, L', 'is_featured' => true],
            ['category_id' => 2, 'name' => 'High Waist Skinny Jeans', 'description' => 'Flattering high waist jeans with a slim fit.', 'price' => 69.99, 'sale_price' => 54.99, 'stock' => 35, 'type' => 'clothes', 'size' => 'XS, S, M, L, XL'],
            ['category_id' => 2, 'name' => 'Silk Blouse', 'description' => 'Elegant silk blouse for a sophisticated look.', 'price' => 89.99, 'stock' => 20, 'type' => 'clothes', 'size' => 'S, M, L'],
            ['category_id' => 2, 'name' => 'Knit Cardigan', 'description' => 'Cozy knit cardigan for layering. Soft and warm.', 'price' => 65.00, 'stock' => 25, 'type' => 'clothes', 'size' => 'S, M, L, XL'],

            ['category_id' => 3, 'name' => 'Classic Leather Sneakers', 'description' => 'Premium leather sneakers with cushioned insole. All-day comfort.', 'price' => 129.99, 'sale_price' => 99.99, 'stock' => 40, 'type' => 'shoes', 'size' => '8, 9, 10, 11, 12', 'is_featured' => true],
            ['category_id' => 3, 'name' => 'Running Performance Shoes', 'description' => 'Lightweight running shoes with advanced cushioning technology.', 'price' => 149.99, 'stock' => 30, 'type' => 'shoes', 'size' => '8, 9, 10, 11, 12'],
            ['category_id' => 3, 'name' => 'Casual Loafers', 'description' => 'Comfortable slip-on loafers for a relaxed style.', 'price' => 89.99, 'stock' => 25, 'type' => 'shoes', 'size' => '8, 9, 10, 11'],

            ['category_id' => 4, 'name' => 'Stiletto Heels', 'description' => 'Elegant stiletto heels for a glamorous look. Comfortable for extended wear.', 'price' => 119.99, 'sale_price' => 89.99, 'stock' => 20, 'type' => 'shoes', 'size' => '6, 7, 8, 9, 10', 'is_featured' => true],
            ['category_id' => 4, 'name' => 'Canvas Sneakers', 'description' => 'Classic canvas sneakers for casual everyday wear.', 'price' => 59.99, 'stock' => 50, 'type' => 'shoes', 'size' => '5, 6, 7, 8, 9'],
            ['category_id' => 4, 'name' => 'Ankle Boots', 'description' => 'Stylish ankle boots with a comfortable block heel.', 'price' => 139.99, 'stock' => 18, 'type' => 'shoes', 'size' => '6, 7, 8, 9'],

            ['category_id' => 5, 'name' => 'Leather Crossbody Bag', 'description' => 'Compact crossbody bag in genuine leather. Multiple compartments.', 'price' => 79.99, 'stock' => 30, 'type' => 'clothes', 'is_featured' => true],
            ['category_id' => 5, 'name' => 'Classic Aviator Sunglasses', 'description' => 'UV400 protection aviator sunglasses. Classic design.', 'price' => 45.00, 'sale_price' => 35.00, 'stock' => 60, 'type' => 'clothes'],
            ['category_id' => 5, 'name' => 'Slim Leather Belt', 'description' => 'Genuine leather belt with brushed buckle. Perfect for any outfit.', 'price' => 39.99, 'stock' => 45, 'type' => 'clothes'],

            ['category_id' => 6, 'name' => 'Kids Cartoon T-Shirt', 'description' => 'Fun cartoon print t-shirt for kids. Soft cotton fabric.', 'price' => 19.99, 'stock' => 80, 'type' => 'clothes', 'size' => '3-4Y, 5-6Y, 7-8Y, 9-10Y'],
            ['category_id' => 6, 'name' => 'Kids Colorful Sneakers', 'description' => 'Bright and colorful sneakers for active kids. Durable sole.', 'price' => 34.99, 'stock' => 50, 'type' => 'shoes', 'size' => '1, 2, 3, 4, 5'],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }

        // Banners
        Banner::create([
            'title' => 'Summer Collection 2026',
            'subtitle' => 'Up to 40% off on selected items',
            'image' => '',
            'link' => '/shop',
            'is_active' => true,
        ]);

        Banner::create([
            'title' => 'New Arrivals - Shoes',
            'subtitle' => 'Step into style with our latest collection',
            'image' => '',
            'link' => '/shop?type=shoes',
            'is_active' => true,
        ]);

        // Settings
        $settings = [
            'store_name' => 'BarnaStore',
            'store_email' => 'info@barnastore.com',
            'store_phone' => '+1 234 567 890',
            'store_address' => '123 Fashion Street, New York, NY 10001',
            'shipping_fee' => '5.99',
            'free_shipping_min' => '50',
            'currency' => 'USD',
        ];

        foreach ($settings as $key => $value) {
            Setting::create(['key' => $key, 'value' => $value]);
        }
    }
}
