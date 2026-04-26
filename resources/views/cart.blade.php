@extends('layout')
@section('title', 'My Cart')

@section('content')

<div class="page-hero">
    <div class="container text-center">
        <p class="hero-kicker">🛒 Shopping Cart</p>
        <h1>Your Cart</h1>
        <p class="text-muted mt-1" style="font-size:.95rem;">Review your items before checkout</p>
    </div>
</div>

<section class="py-5">
    <div class="container">
        <!-- Empty cart (shown when JS reports empty) -->
        <div id="emptyCartMsg" class="text-center py-5 d-none">
            <div style="font-size:4rem; margin-bottom:1rem;">🛍️</div>
            <h4 style="color:#1f2937;">Your cart is empty!</h4>
            <p class="text-muted mb-4">Looks like you haven't added anything yet.</p>
            <a href="{{ route('products') }}" class="btn-pink">Shop Now</a>
        </div>

        <div id="cartContent" class="row gy-4">
            <!-- Cart Items -->
            <div class="col-lg-8">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h5 class="fw-semibold mb-0" style="color:#1f2937;"><span id="itemCount">3</span> Items</h5>
                    <button class="btn btn-sm" style="color:#f43f72; border:none; background:none; font-size:.85rem;" onclick="clearCartUI()">
                        <i class="bi bi-trash3 me-1"></i>Clear All
                    </button>
                </div>

                <div id="cartItemsContainer">
                    <!-- Static sample items (rendered by Blade; JS will sync later) -->
                    @php
                    $sampleItems = [
                        ['id'=>1, 'name'=>'Rose Velvet Lipstick',  'price'=>120, 'qty'=>1, 'image'=>'https://images.unsplash.com/photo-1586495777744-4e6232bf2f5c?w=160&h=160&fit=crop', 'category'=>'Lips'],
                        ['id'=>2, 'name'=>'Peach Kiss Blush On',   'price'=>150, 'qty'=>2, 'image'=>'https://images.unsplash.com/photo-1631214524020-3c69b972b64c?w=160&h=160&fit=crop', 'category'=>'Cheeks'],
                        ['id'=>3, 'name'=>'Glow Skincare Kit',     'price'=>350, 'qty'=>1, 'image'=>'https://images.unsplash.com/photo-1570194065650-d99fb4bedf0a?w=160&h=160&fit=crop', 'category'=>'Skincare'],
                    ];
                    @endphp

                    @foreach($sampleItems as $item)
                    <div class="cart-item-card" data-id="{{ $item['id'] }}" data-price="{{ $item['price'] }}" id="cartRow-{{ $item['id'] }}">
                        <div class="d-flex align-items-center gap-3 flex-wrap">
                            <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="cart-item-img">
                            <div class="flex-grow-1">
                                <p class="small fw-semibold mb-0" style="color:#f43f72; text-transform:uppercase; font-size:.72rem; letter-spacing:.07em;">{{ $item['category'] }}</p>
                                <p class="fw-semibold mb-1" style="color:#1f2937; font-size:.95rem;">{{ $item['name'] }}</p>
                                <p class="mb-0" style="color:#f43f72; font-weight:700; font-size:1rem;">₱{{ number_format($item['price']) }}</p>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <button class="qty-btn" onclick="changeItemQty({{ $item['id'] }}, -1)">−</button>
                                <span class="qty-display" id="qty-{{ $item['id'] }}">{{ $item['qty'] }}</span>
                                <button class="qty-btn" onclick="changeItemQty({{ $item['id'] }}, 1)">+</button>
                            </div>
                            <div class="text-end" style="min-width:90px;">
                                <div class="fw-bold" style="color:#1f2937; font-size:1rem;" id="line-{{ $item['id'] }}">
                                    ₱{{ number_format($item['price'] * $item['qty']) }}
                                </div>
                                <button class="btn btn-sm mt-1" style="color:#9ca3af; border:none; background:none; font-size:.78rem;" onclick="removeItem({{ $item['id'] }})">
                                    <i class="bi bi-x-circle me-1"></i>Remove
                                </button>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Continue Shopping -->
                <a href="{{ route('products') }}" class="btn-pink-outline mt-3 d-inline-block">
                    <i class="bi bi-arrow-left me-2"></i>Continue Shopping
                </a>
            </div>

            <!-- Order Summary -->
            <div class="col-lg-4">
                <div class="cart-summary-card">
                    <h5 class="fw-bold mb-3" style="color:#1f2937;">Order Summary</h5>
                    <div class="d-flex justify-content-between mb-2 small">
                        <span class="text-muted">Subtotal</span>
                        <span class="fw-semibold" id="subtotal">₱770</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2 small">
                        <span class="text-muted">Shipping</span>
                        <span style="color:#16a34a; font-weight:600;">Free</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2 small">
                        <span class="text-muted">Discount</span>
                        <span style="color:#f43f72; font-weight:600;">−₱0</span>
                    </div>
                    <hr class="pink-divider">
                    <div class="d-flex justify-content-between mb-3">
                        <span class="fw-bold" style="color:#1f2937;">Total</span>
                        <span class="fw-bold" style="font-size:1.2rem; color:#f43f72;" id="totalAmount">₱770</span>
                    </div>

                    <!-- Promo code -->
                    <div class="input-group mb-3">
                        <input type="text" class="ps-input" placeholder="Promo code" id="promoInput" style="border-radius:.5rem 0 0 .5rem;">
                        <button class="btn btn-sm btn-ps-signup" style="border-radius:0 .5rem .5rem 0;" onclick="applyPromo()">Apply</button>
                    </div>

                    <a href="{{ route('checkout') }}" class="btn-pink w-100 text-center d-block">
                        <i class="bi bi-credit-card me-2"></i>Proceed to Checkout
                    </a>
                    <div class="d-flex justify-content-center gap-3 mt-3">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/1/15/GCash_logo.svg/2560px-GCash_logo.svg.png" alt="GCash" style="height:20px; opacity:.7;">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/b/b5/PayPal.svg/2560px-PayPal.svg.png" alt="PayPal" style="height:20px; opacity:.7;">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('scripts')
<script>
const prices = { @foreach($sampleItems as $item) {{ $item['id'] }}: {{ $item['price'] }}, @endforeach };

function updateTotal() {
    let total = 0;
    document.querySelectorAll('.cart-item-card').forEach(row => {
        const id    = row.dataset.id;
        const price = parseInt(row.dataset.price);
        const qty   = parseInt(document.getElementById('qty-'+id)?.textContent || 0);
        total += price * qty;
        const lineEl = document.getElementById('line-'+id);
        if (lineEl) lineEl.textContent = '₱' + (price * qty).toLocaleString();
    });
    document.getElementById('subtotal').textContent   = '₱' + total.toLocaleString();
    document.getElementById('totalAmount').textContent = '₱' + total.toLocaleString();
    const count = document.querySelectorAll('.cart-item-card').length;
    document.getElementById('itemCount').textContent = count;
}

function changeItemQty(id, delta) {
    const el = document.getElementById('qty-'+id);
    const newVal = Math.max(1, parseInt(el.textContent) + delta);
    el.textContent = newVal;
    updateTotal();
    updateCartBadge();
}

function removeItem(id) {
    const row = document.getElementById('cartRow-'+id);
    if (row) { row.style.transition='opacity .4s'; row.style.opacity='0'; setTimeout(()=>{ row.remove(); updateTotal(); },400); }
}

function clearCartUI() {
    if (!confirm('Remove all items?')) return;
    document.querySelectorAll('.cart-item-card').forEach(r => r.remove());
    updateTotal();
    document.getElementById('emptyCartMsg').classList.remove('d-none');
    document.getElementById('cartContent').classList.add('d-none');
}

function applyPromo() {
    const code = document.getElementById('promoInput').value.trim().toUpperCase();
    if (code === 'PINKWELCOME') showToast('Promo Applied! 🎉', '20% discount has been applied.', '✅');
    else showToast('Invalid Code', 'Please try a valid promo code.', '❌');
}

updateTotal();
</script>
@endsection
