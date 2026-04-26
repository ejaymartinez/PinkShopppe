@extends('layout')
@section('title', 'Home')

@section('content')

<!-- ======================== HERO ======================== -->
<section class="hero-section">
    <div class="container position-relative" style="z-index:1;">
        <div class="row align-items-center gy-5">
            <div class="col-lg-6">
                <span class="hero-eyebrow">✨ New Season Collection</span>
                <h1 class="hero-title mb-3">
                    Discover Your<br>
                    <span class="highlight">Beautiful Self</span>
                </h1>
                <p class="hero-subtitle mb-4">
                    Pink Shoppe brings you the finest beauty, skincare, and fashion – curated with love for the modern woman who dares to glow.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('products') }}" class="btn-pink">
                        <i class="bi bi-grid-fill me-2"></i>Shop Now
                    </a>
                </div>
            </div>
            <div class="col-lg-6 hero-image-wrap">
                <div class="position-relative d-inline-block w-100">
                    <img
    src="{{ asset('image/ps.jpg') }}"
    alt="Pink Shoppe Hero – Beautiful woman with cosmetics"
    class="hero-img-main">
                   
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ======================== TRUST BADGES ======================== -->
<section class="py-3" style="background:#fff0f5; border-bottom:1px solid #ffc2d4;">
    <div class="container">
        <div class="row row-cols-2 row-cols-md-4 gy-2 text-center">
            @foreach([['✅','100% Authentic','Genuine products only'],['💳','Secure Payment','GCash & PayPal'],['💖','Easy Returns','7-day hassle-free']] as $badge)
            <div class="col">
                <div class="d-flex align-items-center justify-content-center gap-2">
                    <span style="font-size:1.5rem;">{{ $badge[0] }}</span>
                    <div class="text-start">
                        <div style="font-size:0.85rem; font-weight:700; color:#1f2937;">{{ $badge[1] }}</div>
                        <div style="font-size:0.75rem; color:#6b7280;">{{ $badge[2] }}</div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ======================== FEATURED PRODUCTS ======================== -->
<section class="py-5 mt-2" id="featured">
    <div class="container">
        <div class="text-center mb-5">
            <p class="section-subtitle small fw-semibold text-uppercase ls-2" style="color:#f43f72; letter-spacing:.1em;">Curated For You</p>
            <h2 class="section-title">Featured Products</h2>
            <div class="section-divider mx-auto"></div>
        </div>
        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
            @foreach($products as $product)
            <div class="col">
                <div class="product-card h-100">
                    <div class="product-card-img-wrap">
                        <a href="{{ route('product.details', $product['id']) }}">
                            <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}" loading="lazy">
                        </a>
                        <span class="product-badge">{{ $product['category'] }}</span>
                        <button class="product-wishlist" onclick="toggleWishlist(this)" title="Wishlist">
                            <i class="bi bi-heart-fill" style="font-size:0.9rem;"></i>
                        </button>
                    </div>
                    <div class="product-card-body">
                        <div class="product-category">{{ $product['category'] }}</div>
                        <div class="product-name">
                            <a href="{{ route('product.details', $product['id']) }}" style="color:inherit; text-decoration:none;">{{ $product['name'] }}</a>
                        </div>
                        <div class="star-rating mb-1">★★★★★ <span style="color:#6b7280; font-size:0.75rem;">({{ rand(80,250) }})</span></div>
                        <div class="d-flex align-items-center justify-content-between mt-auto">
                            <div class="product-price">₱{{ number_format($product['price']) }}</div>
                        </div>
                        <button class="btn-add-cart" onclick="addToCart({{ $product['id'] }}, '{{ addslashes($product['name']) }}', {{ $product['price'] }}, '{{ $product['image'] }}')">
                            <i class="bi bi-bag-plus me-1"></i> Add to Cart
                        </button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="text-center mt-5">
            <a href="{{ route('products') }}" class="btn-pink">
                <i class="bi bi-grid me-2"></i>View All Products
            </a>
        </div>
    </div>
</section>

<!-- ======================== PROMO BANNER ======================== -->
<section class="py-5 my-2" style="background: linear-gradient(135deg, #f43f72 0%, #9d174d 100%); position:relative; overflow:hidden;">
    <div style="position:absolute; top:-50%; right:-10%; width:60vw; height:60vw; background:rgba(255,255,255,0.07); border-radius:50%;"></div>
    <div class="container position-relative text-center text-white" style="z-index:1;">
        <p style="font-size:0.85rem; font-weight:700; letter-spacing:.15em; text-transform:uppercase; opacity:.8;">Limited Time Offer</p>
        <h2 style="font-family:'Playfair Display',serif; font-size:clamp(2rem,5vw,3.5rem); font-weight:600; margin-bottom:0.75rem;">Get 20% Off Your First Order</h2>
        <p style="font-size:1rem; opacity:.9; max-width:500px; margin:0 auto 1.5rem;">Use code <strong style="background:rgba(255,255,255,.2); padding:.15rem .5rem; border-radius:.25rem;">PINKWELCOME</strong> at checkout.</p>
        <a href="{{ route('products') }}" style="background:white; color:#f43f72; font-weight:700; padding:.75rem 2rem; border-radius:.5rem; text-decoration:none; display:inline-block; transition:all .3s;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform=''">
            <i class="bi bi-lightning-fill me-2"></i>Shop the Sale
        </a>
    </div>
</section>

<!-- ======================== CATEGORIES ======================== -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Shop by Category</h2>
            <div class="section-divider mx-auto"></div>
        </div>
        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-6 g-3 text-center">
            @foreach([['💄','Lips'],['🌸','Cheeks'],['👁️','Eyes'],['✨','Face'],['🧴','Skincare'],['👜','Bags']] as $cat)
            <div class="col">
                <a href="{{ route('products') }}" class="text-decoration-none d-block">
                    <div style="background:linear-gradient(135deg,#fff0f5,#ffe0ea); border:1.5px solid #ffc2d4; border-radius:1rem; padding:1.5rem 1rem; transition:all .3s; cursor:pointer;" onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='0 8px 24px rgba(244,63,114,.2)'" onmouseout="this.style.transform='';this.style.boxShadow=''">
                        <div style="font-size:2rem; margin-bottom:.5rem;">{{ $cat[0] }}</div>
                        <div style="font-size:.85rem; font-weight:600; color:#1f2937;">{{ $cat[1] }}</div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>

@endsection

@section('scripts')
<script>
function toggleWishlist(btn) {
    const icon = btn.querySelector('i');
    const active = icon.style.color === 'rgb(244, 63, 114)';
    icon.style.color = active ? '' : '#f43f72';
    btn.style.color  = active ? '' : '#f43f72';
    showToast(active ? 'Removed from Wishlist' : 'Added to Wishlist! 💖', active ? 'Item removed.' : 'Keep shopping to find more!', active ? '🗑️' : '💖');
}
</script>
@endsection
