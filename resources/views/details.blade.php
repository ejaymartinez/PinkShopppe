@extends('layout')
@section('title', $product['name'])

@section('content')

<div class="page-hero py-4">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0" style="font-size:.82rem;">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" style="color:#f43f72; text-decoration:none;">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('products') }}" style="color:#f43f72; text-decoration:none;">Products</a></li>
                <li class="breadcrumb-item active text-muted">{{ $product['name'] }}</li>
            </ol>
        </nav>
    </div>
</div>

<section class="py-5">
    <div class="container">
        <div class="row gy-5">
            <!-- Images -->
            <div class="col-lg-5">
                <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}" class="detail-img mb-3" id="mainImg">
                <!-- Thumbnail row (same image for demo) -->
                <div class="d-flex gap-2">
                    @for($i = 0; $i < 4; $i++)
                    <img src="{{ $product['image'] }}" alt="Thumb" class="detail-thumb {{ $i === 0 ? 'active' : '' }}"
                         onclick="document.getElementById('mainImg').src=this.src; document.querySelectorAll('.detail-thumb').forEach(t=>t.classList.remove('active')); this.classList.add('active');">
                    @endfor
                </div>
            </div>

            <!-- Info -->
            <div class="col-lg-7">
                <span class="product-badge" style="position:static; display:inline-block; margin-bottom:.75rem;">{{ $product['category'] }}</span>
                <h1 style="font-family:'Playfair Display',serif; font-size:clamp(1.6rem,3vw,2.4rem); font-weight:600; color:#1f2937; line-height:1.2; margin-bottom:.5rem;">
                    {{ $product['name'] }}
                </h1>

                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="star-rating fs-5">★★★★★</div>
                    <span class="text-muted" style="font-size:.85rem;">4.9 ({{ rand(120,400) }} reviews)</span>
                </div>

                <div class="d-flex align-items-baseline gap-3 mb-3">
                    <span style="font-family:'Playfair Display',serif; font-size:2rem; font-weight:700; color:#f43f72;">₱{{ number_format($product['price']) }}</span>
                    <span class="text-muted text-decoration-line-through" style="font-size:1.1rem;">₱{{ number_format($product['price'] * 1.3) }}</span>
                    <span style="background:#fff0f5; color:#f43f72; font-size:.78rem; font-weight:700; padding:.2rem .6rem; border-radius:999px; border:1px solid #ffc2d4;">Save 23%</span>
                </div>

                <hr class="pink-divider">

                <p style="color:#4b5563; line-height:1.8; font-size:.95rem;">{{ $product['description'] }}</p>

                <!-- Color / Shade picker -->
                <div class="mb-3">
                    <p class="fw-semibold mb-2" style="font-size:.9rem; color:#1f2937;">Shade: <span id="shadeLabel" style="color:#f43f72;">Rose Pink</span></p>
                    <div class="d-flex gap-2">
                        @foreach(['#f43f72','#ff9bb5','#ff6b96','#e11d5a','#be1249'] as $i => $color)
                        <button onclick="document.getElementById('shadeLabel').textContent=['Rose Pink','Peachy','Coral','Ruby','Vintage'][${{ $i }}]; document.querySelectorAll('.shade-swatch').forEach(s=>s.style.outline=''); this.style.outline='2.5px solid #f43f72'; this.style.outlineOffset='3px';"
                            class="shade-swatch" style="width:28px;height:28px;border-radius:50%;background:{{ $color }};border:none;cursor:pointer;{{ $i===0?'outline:2.5px solid #f43f72;outline-offset:3px;':'' }}" title="{{ $color }}"></button>
                        @endforeach
                    </div>
                </div>

                <!-- Quantity -->
                <div class="mb-4">
                    <p class="fw-semibold mb-2" style="font-size:.9rem; color:#1f2937;">Quantity</p>
                    <div class="d-flex align-items-center gap-2">
                        <button class="qty-btn" onclick="changeQty(-1)">−</button>
                        <span class="qty-display" id="detailQty">1</span>
                        <button class="qty-btn" onclick="changeQty(1)">+</button>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-3">
                    <button class="btn-pink flex-grow-1" style="max-width:240px;"
                        onclick="addToCart({{ $product['id'] }}, '{{ addslashes($product['name']) }}', {{ $product['price'] }}, '{{ $product['image'] }}'); showBuyNow();">
                        <i class="bi bi-bag-plus me-2"></i>Add to Cart
                    </button>
                    <a href="{{ route('checkout') }}" class="btn-pink-outline flex-grow-1" style="max-width:200px; text-align:center;">
                        <i class="bi bi-lightning-charge me-1"></i>Buy Now
                    </a>
                </div>

                <div class="d-flex flex-wrap gap-3 mt-3">
                    <span style="font-size:.82rem; color:#6b7280;"><i class="bi bi-arrow-return-left me-1" style="color:#f43f72;"></i>7-day returns</span>
                    <span style="font-size:.82rem; color:#6b7280;"><i class="bi bi-shield-check me-1" style="color:#f43f72;"></i>100% Authentic</span>
                </div>
            </div>
        </div>

        <!-- Related Products -->
        <hr class="pink-divider mt-5">
        <div class="mt-4">
            <h2 class="section-title text-center mb-2">You Might Also Like</h2>
            <div class="section-divider mx-auto mb-4"></div>
            <div class="row row-cols-2 row-cols-md-4 g-4">
                @foreach($related as $rel)
                @if($rel['id'] !== $product['id'])
                <div class="col">
                    <div class="product-card h-100">
                        <div class="product-card-img-wrap">
                            <a href="{{ route('product.details', $rel['id']) }}">
                                <img src="{{ $rel['image'] }}" alt="{{ $rel['name'] }}" loading="lazy">
                            </a>
                            <span class="product-badge">{{ $rel['category'] }}</span>
                        </div>
                        <div class="product-card-body">
                            <div class="product-category">{{ $rel['category'] }}</div>
                            <div class="product-name">
                                <a href="{{ route('product.details', $rel['id']) }}" style="color:inherit;text-decoration:none;">{{ $rel['name'] }}</a>
                            </div>
                            <div class="product-price">₱{{ number_format($rel['price']) }}</div>
                            <button class="btn-add-cart" onclick="addToCart({{ $rel['id'] }}, '{{ addslashes($rel['name']) }}', {{ $rel['price'] }}, '{{ $rel['image'] }}')">
                                <i class="bi bi-bag-plus me-1"></i> Add to Cart
                            </button>
                        </div>
                    </div>
                </div>
                @endif
                @endforeach
            </div>
        </div>
    </div>
</section>

@endsection

@section('scripts')
<script>
function changeQty(delta) {
    const el = document.getElementById('detailQty');
    const val = Math.max(1, parseInt(el.textContent) + delta);
    el.textContent = val;
}
function showBuyNow() {
    sessionStorage.setItem('fromProduct', 'true');
}
</script>
@endsection
