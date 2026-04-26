@extends('layout')
@section('title', 'Checkout')

@section('content')

<div class="page-hero">
    <div class="container text-center">
        <p class="hero-kicker">🛍️ Final Step</p>
        <h1>Checkout</h1>
        <p class="text-muted mt-1" style="font-size:.95rem;">Fill in your details to complete your order</p>
    </div>
</div>

<!-- Steps indicator -->
<div class="bg-white border-bottom" style="border-color:#ffc2d4!important;">
    <div class="container py-3">
        <div class="d-flex justify-content-center align-items-center gap-3 gap-md-5 flex-wrap">
            @foreach([['1','Cart','bi-bag-check','done'],['2','Details','bi-person-fill','active'],['3','Payment','bi-credit-card',''],['4','Done','bi-check-circle','']] as $step)
            <div class="d-flex align-items-center gap-2">
                <div style="width:32px;height:32px;border-radius:50%;background:{{ $step[3]==='done'?'#16a34a':($step[3]==='active'?'linear-gradient(135deg,#f43f72,#be1249)':'#e5e7eb') }};color:{{ in_array($step[3],['done','active'])?'white':'#9ca3af' }};display:flex;align-items:center;justify-content:center;font-size:.8rem;font-weight:700;">
                    {{ $step[3]==='done' ? '✓' : $step[0] }}
                </div>
                <span style="font-size:.82rem;font-weight:{{ $step[3]===\'active\'?\'700\':\'400\' }};color:{{ $step[3]===\'active\'?\'#f43f72\':($step[3]===\'done\'?\'#16a34a\':\'#9ca3af\') }};">{{ $step[1] }}</span>
            </div>
            @if(!$loop->last)<div style="flex:1;max-width:60px;height:1.5px;background:linear-gradient(90deg,#ffc2d4,#e5e7eb);"></div>@endif
            @endforeach
        </div>
    </div>
</div>

<section class="py-5" id="checkoutForm">
    <div class="container">
        <div class="row gy-4">
            <!-- Left: Form -->
            <div class="col-lg-7">
                <!-- Contact Info -->
                <div class="ps-form-card mb-4">
                    <h5 class="fw-bold mb-4" style="color:#1f2937;"><i class="bi bi-person-fill me-2" style="color:#f43f72;"></i>Contact Information</h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold" style="color:#4b5563;">First Name</label>
                            <input type="text" class="ps-input" placeholder="Maria" id="firstName">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold" style="color:#4b5563;">Last Name</label>
                            <input type="text" class="ps-input" placeholder="Santos" id="lastName">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold" style="color:#4b5563;">Email</label>
                            <input type="email" class="ps-input" placeholder="maria@email.com" id="email">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold" style="color:#4b5563;">Phone Number</label>
                            <input type="tel" class="ps-input" placeholder="+63 9XX XXX XXXX" id="phone">
                        </div>
                    </div>
                </div>

                <!-- Shipping -->
                <div class="ps-form-card mb-4">
                    <h5 class="fw-bold mb-4" style="color:#1f2937;"><i class="bi bi-truck me-2" style="color:#f43f72;"></i>Shipping Address</h5>
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label small fw-semibold" style="color:#4b5563;">Street Address</label>
                            <input type="text" class="ps-input" placeholder="123 Sampaguita Street" id="address">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold" style="color:#4b5563;">City</label>
                            <input type="text" class="ps-input" placeholder="Manila" id="city">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold" style="color:#4b5563;">Province</label>
                            <input type="text" class="ps-input" placeholder="Metro Manila" id="province">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold" style="color:#4b5563;">ZIP Code</label>
                            <input type="text" class="ps-input" placeholder="1000" id="zip">
                        </div>
                    </div>
                </div>

                <!-- Payment -->
                <div class="ps-form-card">
                    <h5 class="fw-bold mb-4" style="color:#1f2937;"><i class="bi bi-credit-card me-2" style="color:#f43f72;"></i>Payment Method</h5>
                    <div class="row g-3" id="paymentOptions">
                        <!-- GCash -->
                        <div class="col-md-6">
                            <div class="payment-option selected" id="payGCash" onclick="selectPayment('GCash')">
                                <div class="d-flex align-items-center gap-3">
                                    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/1/15/GCash_logo.svg/2560px-GCash_logo.svg.png" alt="GCash" style="height:28px;">
                                    <div>
                                        <div class="payment-name">GCash</div>
                                        <div class="payment-desc">Send to 0917-123-4567</div>
                                    </div>
                                </div>
                                <!-- GCash Details -->
                                <div id="gcashDetails" class="mt-3">
                                    <div style="background:linear-gradient(135deg,#007AFF,#0055FF); border-radius:.75rem; padding:1rem; color:white; text-align:center;">
                                        <div style="font-size:.78rem; opacity:.8; margin-bottom:.25rem;">GCash Number</div>
                                        <div style="font-size:1.2rem; font-weight:700; letter-spacing:.05em;">0917 123 4567</div>
                                        <div style="font-size:.78rem; opacity:.8; margin-top:.25rem;">Account: Pink Shoppe PH</div>
                                    </div>
                                    <div class="mt-2">
                                        <label class="form-label small fw-semibold" style="color:#4b5563;">Upload Receipt</label>
                                        <div style="border:2px dashed #ffc2d4; border-radius:.5rem; padding:1.25rem; text-align:center; cursor:pointer; transition:all .3s; background:#fff0f5;" onclick="document.getElementById('gcashFile').click()">
                                            <i class="bi bi-cloud-upload" style="font-size:1.5rem; color:#f43f72;"></i>
                                            <p class="mb-0 mt-1 small" style="color:#6b7280;">Click to upload screenshot</p>
                                            <input type="file" id="gcashFile" accept="image/*" style="display:none;" onchange="showReceiptPreview(this)">
                                        </div>
                                        <div id="receiptPreview" class="mt-2 d-none">
                                            <img id="rcptImg" src="" style="max-height:120px; border-radius:.5rem; border:1.5px solid #ffc2d4;">
                                            <p class="small text-success mt-1 mb-0"><i class="bi bi-check-circle me-1"></i>Receipt uploaded!</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- PayPal -->
                        <div class="col-md-6">
                            <div class="payment-option" id="payPayPal" onclick="selectPayment('PayPal')">
                                <div class="d-flex align-items-center gap-3">
                                    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/b/b5/PayPal.svg/2560px-PayPal.svg.png" alt="PayPal" style="height:28px;">
                                    <div>
                                        <div class="payment-name">PayPal</div>
                                        <div class="payment-desc">Pay securely online</div>
                                    </div>
                                </div>
                                <div id="paypalDetails" class="mt-3 d-none">
                                    <button type="button" style="background:linear-gradient(135deg,#009cde,#003087);color:white;border:none;border-radius:.5rem;padding:.75rem 1.5rem;font-size:.9rem;font-weight:700;width:100%;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:.5rem;" onclick="alert('PayPal integration coming soon! 💙')">
                                        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/b/b5/PayPal.svg/2560px-PayPal.svg.png" alt="PayPal" style="height:16px; filter:brightness(10);">
                                        Pay with PayPal
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- COD -->
                        <div class="col-md-12">
                            <div class="payment-option" id="payCOD" onclick="selectPayment('COD')">
                                <div class="d-flex align-items-center gap-3">
                                    <span style="font-size:1.8rem;">💵</span>
                                    <div>
                                        <div class="payment-name">Cash on Delivery</div>
                                        <div class="payment-desc">Pay when your order arrives</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right: Summary -->
            <div class="col-lg-5">
                <div class="cart-summary-card" style="position:sticky; top:90px;">
                    <h5 class="fw-bold mb-3" style="color:#1f2937;">Order Summary</h5>
                    @php
                    $items = [
                        ['name'=>'Rose Velvet Lipstick', 'price'=>120, 'qty'=>1],
                        ['name'=>'Peach Kiss Blush On',  'price'=>150, 'qty'=>2],
                        ['name'=>'Glow Skincare Kit',    'price'=>350, 'qty'=>1],
                    ];
                    $subtotal = array_sum(array_map(fn($i) => $i['price']*$i['qty'], $items));
                    @endphp
                    @foreach($items as $item)
                    <div class="d-flex justify-content-between mb-2 small">
                        <span class="text-muted">{{ $item['name'] }} × {{ $item['qty'] }}</span>
                        <span class="fw-semibold">₱{{ number_format($item['price'] * $item['qty']) }}</span>
                    </div>
                    @endforeach
                    <hr class="pink-divider">
                    <div class="d-flex justify-content-between mb-2 small">
                        <span class="text-muted">Subtotal</span>
                        <span class="fw-semibold">₱{{ number_format($subtotal) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2 small">
                        <span class="text-muted">Shipping</span>
                        <span style="color:#16a34a; font-weight:600;">Free 🎉</span>
                    </div>
                    <hr class="pink-divider">
                    <div class="d-flex justify-content-between mb-4">
                        <span class="fw-bold fs-6">Total</span>
                        <span class="fw-bold" style="color:#f43f72; font-size:1.3rem;">₱{{ number_format($subtotal) }}</span>
                    </div>
                    <button class="btn-pink w-100 text-center" onclick="placeOrder()">
                        <i class="bi bi-bag-check-fill me-2"></i>Place Order
                    </button>
                    <p class="text-center small text-muted mt-3 mb-0">
                        <i class="bi bi-shield-lock me-1" style="color:#f43f72;"></i>
                        Secure checkout · SSL Encrypted
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Confirmation Modal -->
<div class="modal fade" id="confirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:1.25rem; border:1px solid #ffc2d4; overflow:hidden;">
            <div class="modal-body p-0">
                <div style="background:linear-gradient(135deg,#fff0f5,#ffe0ea); padding:2.5rem; text-align:center;">
                    <div class="confetti-icon mb-3">🎉</div>
                    <h4 style="font-family:'Playfair Display',serif; color:#1f2937; font-weight:600;">Order Placed!</h4>
                    <p style="color:#4b5563; font-size:.95rem; max-width:320px; margin:0 auto 1.5rem;">
                        Thank you for shopping at Pink Shoppe! Your order has been received and will be processed shortly. 💖
                    </p>
                    <div style="background:white; border-radius:.75rem; border:1px solid #ffc2d4; padding:1rem; margin-bottom:1.5rem;">
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="text-muted">Order ID</span>
                            <span class="fw-semibold" id="orderId">#PS-00123</span>
                        </div>
                        <div class="d-flex justify-content-between small">
                            <span class="text-muted">Estimated Delivery</span>
                            <span class="fw-semibold">3–5 Business Days</span>
                        </div>
                    </div>
                    <div class="d-flex gap-2 justify-content-center">
                        <a href="{{ route('home') }}" class="btn-pink">
                            <i class="bi bi-house me-1"></i>Go Home
                        </a>
                        <a href="{{ route('products') }}" class="btn-pink-outline">
                            Shop More
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
let selectedPayment = 'GCash';

function selectPayment(method) {
    selectedPayment = method;
    ['GCash','PayPal','COD'].forEach(m => {
        document.getElementById('pay'+m).classList.remove('selected');
    });
    document.getElementById('pay'+method).classList.add('selected');
    // Show/hide sub-panels
    document.getElementById('gcashDetails').classList.toggle('d-none', method !== 'GCash');
    document.getElementById('paypalDetails').classList.toggle('d-none', method !== 'PayPal');
}

function placeOrder() {
    const required = ['firstName','lastName','email','phone','address','city','province','zip'];
    let missing = false;
    required.forEach(id => {
        const el = document.getElementById(id);
        if (!el.value.trim()) {
            el.style.borderColor = '#f43f72';
            el.style.boxShadow   = '0 0 0 3px rgba(244,63,114,.15)';
            missing = true;
        } else {
            el.style.borderColor = '';
            el.style.boxShadow   = '';
        }
    });
    if (missing) { showToast('Missing Fields', 'Please fill in all required fields.', '⚠️'); return; }

    const orderId = '#PS-' + Math.floor(10000 + Math.random() * 90000);
    document.getElementById('orderId').textContent = orderId;
    localStorage.removeItem('psCart');
    updateCartBadge();
    new bootstrap.Modal(document.getElementById('confirmModal')).show();
}

function showReceiptPreview(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            document.getElementById('rcptImg').src = e.target.result;
            document.getElementById('receiptPreview').classList.remove('d-none');
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection
