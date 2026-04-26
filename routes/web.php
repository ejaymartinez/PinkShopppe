<?php

use Illuminate\Support\Facades\Route;

$products = [
    ['id' => 1, 'name' => 'Rose Velvet Lipstick',    'price' => 120, 'category' => 'Lips',      'image' => 'https://images.unsplash.com/photo-1586495777744-4e6232bf2f5c?w=400&h=400&fit=crop', 'description' => 'A luxurious, long-lasting lipstick in rich rose tones. Creamy formula that keeps lips moisturized all day.'],
    ['id' => 2, 'name' => 'Peach Kiss Blush On',     'price' => 150, 'category' => 'Cheeks',    'image' => 'https://images.unsplash.com/photo-1631214524020-3c69b972b64c?w=400&h=400&fit=crop', 'description' => 'Silky smooth blush in a warm peach tone. Buildable coverage for a healthy, natural flush.'],
    ['id' => 3, 'name' => 'Glow Skincare Kit',       'price' => 350, 'category' => 'Skincare',  'image' => 'https://images.unsplash.com/photo-1570194065650-d99fb4bedf0a?w=400&h=400&fit=crop', 'description' => 'Complete 4-piece skincare set with cleanser, toner, serum, and moisturizer. For radiant, glowing skin.'],
    ['id' => 4, 'name' => 'Pink Quilted Bag',        'price' => 500, 'category' => 'Bags',      'image' => 'https://images.unsplash.com/photo-1548036328-c9fa89d128fa?w=400&h=400&fit=crop', 'description' => 'Elegant quilted bag in soft pink. Perfect for everyday use or special occasions.'],
    ['id' => 5, 'name' => 'Blossom Eye Palette',     'price' => 280, 'category' => 'Eyes',      'image' => 'https://images.unsplash.com/photo-1512496015851-a90fb38ba796?w=400&h=400&fit=crop', 'description' => 'A 12-shade palette featuring matte and shimmer tones inspired by cherry blossoms.'],
    ['id' => 6, 'name' => 'Dewy Skin Foundation',   'price' => 199, 'category' => 'Face',      'image' => 'https://images.unsplash.com/photo-1596462502278-27bfdc403348?w=400&h=400&fit=crop', 'description' => 'Lightweight, full-coverage foundation with a dewy finish. Infused with hyaluronic acid for all-day hydration.'],
    ['id' => 7, 'name' => 'Cotton Candy Perfume',   'price' => 450, 'category' => 'Fragrance', 'image' => 'https://images.unsplash.com/photo-1541643600914-78b084683702?w=400&h=400&fit=crop', 'description' => 'A sweet, playful fragrance with notes of cotton candy, vanilla, and fresh florals.'],
    ['id' => 8, 'name' => 'Pearl Glow Highlighter', 'price' => 175, 'category' => 'Face',      'image' => 'https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?w=400&h=400&fit=crop', 'description' => 'Luminous pearl highlighter for a blinding, glass-skin glow. Finely milled for seamless blending.'],
];

Route::get('/', fn() => view('home', ['products' => array_slice($products, 0, 4)]))->name('home');

Route::get('/products', fn() => view('products', ['products' => $products]))->name('products');

Route::get('/products/{id}', function ($id) use ($products) {
    $product = collect($products)->firstWhere('id', (int)$id);
    if (!$product) abort(404);
    return view('details', ['product' => $product, 'related' => array_slice($products, 0, 4)]);
})->name('product.details');

Route::get('/cart',     fn() => view('cart'))->name('cart');
Route::get('/checkout', fn() => view('checkout'))->name('checkout');
Route::get('/login',    fn() => view('login'))->name('login');
Route::get('/signup',   fn() => view('signup'))->name('signup');
