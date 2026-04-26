@extends('layout')
@section('title', 'All Products')

@section('content')

<!-- Page Hero -->
<div class="page-hero">
    <div class="container text-center">
        <p class="hero-kicker">🌸 Our Collection</p>
        <h1>All Products</h1>
        <p class="text-muted mt-1" style="font-size:.95rem;">Discover {{ count($products) }} handpicked beauty & lifestyle products</p>
    </div>
</div>

<section class="py-5">
    <div class="container">
        <!-- Category Filter -->
        <div class="d-flex flex-wrap gap-2 mb-4" id="categoryFilter">
            <button class="category-pill active" data-cat="all" onclick="filterCat(this,'all')">🛍️ All</button>
            <button class="category-pill" data-cat="lips"      onclick="filterCat(this,'lips')">💄 Lips</button>
            <button class="category-pill" data-cat="cheeks"    onclick="filterCat(this,'cheeks')">🌸 Cheeks</button>
            <button class="category-pill" data-cat="eyes"      onclick="filterCat(this,'eyes')">👁️ Eyes</button>
            <button class="category-pill" data-cat="face"      onclick="filterCat(this,'face')">✨ Face</button>
            <button class="category-pill" data-cat="skincare"  onclick="filterCat(this,'skincare')">🧴 Skincare</button>
            <button class="category-pill" data-cat="bags"      onclick="filterCat(this,'bags')">👜 Bags</button>
            <button class="category-pill" data-cat="fragrance" onclick="filterCat(this,'fragrance')">🌺 Fragrance</button>
        </div>

        <!-- Sort Bar -->
        <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
            <p class="text-muted small mb-0" id="countLabel">Showing {{ count($products) }} products</p>
            <select class="form-select form-select-sm" style="width:auto; border:1.5px solid #ffc2d4; border-radius:.5rem; font-size:.85rem;" onchange="sortProducts(this.value)">
                <option value="">Sort by: Featured</option>
                <option value="price-asc">Price: Low to High</option>
                <option value="price-desc">Price: High to Low</option>
                <option value="name">Name A–Z</option>
            </select>
        </div>

        <!-- Product Grid -->
        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-4 g-4" id="productGrid">
            @foreach($products as $product)
            <div class="col product-item" data-cat="{{ strtolower($product['category']) }}" data-price="{{ $product['price'] }}" data-name="{{ strtolower($product['name']) }}">
                <div class="product-card h-100">
                    <div class="product-card-img-wrap">
                        <a href="{{ route('product.details', $product['id']) }}">
                            <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}" loading="lazy">
                        </a>
                        <span class="product-badge">{{ $product['category'] }}</span>
                        <button class="product-wishlist" onclick="toggleWishlist(this)" title="Wishlist">
                            <i class="bi bi-heart-fill" style="font-size:.9rem;"></i>
                        </button>
                    </div>
                    <div class="product-card-body">
                        <div class="product-category">{{ $product['category'] }}</div>
                        <div class="product-name">
                            <a href="{{ route('product.details', $product['id']) }}" style="color:inherit;text-decoration:none;">{{ $product['name'] }}</a>
                        </div>
                        <div class="star-rating mb-1">★★★★★ <span style="color:#6b7280;font-size:.75rem;">({{ rand(60,300) }})</span></div>
                        <div class="product-price">₱{{ number_format($product['price']) }}</div>
                        <button class="btn-add-cart" onclick="addToCart({{ $product['id'] }}, '{{ addslashes($product['name']) }}', {{ $product['price'] }}, '{{ $product['image'] }}')">
                            <i class="bi bi-bag-plus me-1"></i> Add to Cart
                        </button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Empty state -->
        <div id="emptyState" class="text-center py-5 d-none">
            <div style="font-size:3rem; margin-bottom:1rem;">🔍</div>
            <h5 style="color:#6b7280;">No products found in this category.</h5>
            <button class="btn-pink mt-3" onclick="filterCat(document.querySelector('[data-cat=all]'),'all')">View All</button>
        </div>
    </div>
</section>

@endsection

@section('scripts')
<script>
const items = Array.from(document.querySelectorAll('.product-item'));

function filterCat(btn, cat) {
    document.querySelectorAll('.category-pill').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    let visible = 0;
    items.forEach(item => {
        const show = cat === 'all' || item.dataset.cat === cat;
        item.style.display = show ? '' : 'none';
        if (show) visible++;
    });
    document.getElementById('countLabel').textContent = 'Showing ' + visible + ' products';
    document.getElementById('emptyState').classList.toggle('d-none', visible > 0);
}

function sortProducts(val) {
    const grid = document.getElementById('productGrid');
    const sorted = [...items].sort((a, b) => {
        if (val === 'price-asc')  return +a.dataset.price - +b.dataset.price;
        if (val === 'price-desc') return +b.dataset.price - +a.dataset.price;
        if (val === 'name')       return a.dataset.name.localeCompare(b.dataset.name);
        return 0;
    });
    sorted.forEach(el => grid.appendChild(el));
}

function toggleWishlist(btn) {
    const icon = btn.querySelector('i');
    const active = icon.style.color === 'rgb(244, 63, 114)';
    icon.style.color = active ? '' : '#f43f72';
    btn.style.color  = active ? '' : '#f43f72';
    showToast(active ? 'Removed from Wishlist' : 'Added to Wishlist! 💖', active ? 'Item removed.' : 'Keep shopping!', active ? '🗑️' : '💖');
}
</script>
@endsection
