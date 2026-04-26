<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Pink Shoppe – Your premier destination for beauty, skincare, and fashion. Shop the latest trends in pink.">
    <title>@yield('title', 'Pink Shoppe') | Pink Shoppe 🌸</title>
    <!-- Bootstrap 5 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
    @yield('head')
</head>
<body>

<!-- ======================== NAVBAR ======================== -->
<nav class="navbar navbar-expand-lg ps-navbar">
    <div class="container">
        <!-- Left: Logo -->
         <a class="navbar-brand me-auto d-flex align-items-center" href="{{ route('home') }}">
    <img src="{{ asset('image/pinkshoplogo.jpg') }}" alt="Pink Shoppe Logo" class="logo-img">
    <span class="ms-2">Pink Shoppe</span>
</a>
        
        <!-- Hamburger -->
        <button class="navbar-toggler border-0 shadow-none me-2" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain" aria-controls="navbarMain" aria-expanded="false" aria-label="Toggle navigation">
            <span style="font-size:1.4rem;color:#f43f72;"><i class="bi bi-list"></i></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMain">
            <!-- Center: Nav Links -->
            <ul class="navbar-nav mx-auto gap-1">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('products') ? 'active' : '' }}" href="{{ route('products') }}">Products</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#about-section" onclick="smoothToAbout(event)">About</a>
                </li>
            </ul>

            <!-- Right: Actions -->
            <div class="d-flex align-items-center gap-2 mt-2 mt-lg-0">
                <a href="{{ route('cart') }}" class="cart-icon-btn" title="View Cart">
                    <i class="bi bi-bag-heart-fill"></i>
                    <span class="cart-badge" id="cartBadge">3</span>
                </a>
                <a href="{{ route('login') }}" class="btn-ps-login">Login</a>
                <a href="{{ route('signup') }}" class="btn-ps-signup">Sign Up</a>
            </div>
        </div>
    </div>
</nav>
<!-- ======================================================= -->

<!-- Page Content -->
@yield('content')

<!-- ======================== FOOTER ======================== -->
<footer class="ps-footer" id="about-section">
    <div class="container">
        <div class="row gy-4">
            <div class="col-lg-4">
                <a class="navbar-brand me-auto d-flex align-items-center" href="{{ route('home') }}">
    <img src="{{ asset('image/pinkshoplogo.jpg') }}" alt="Pink Shoppe Logo" class="logo-img">
    <span class="brand-name mb-2">Pink Shoppe</span>
</a>
               
                <p class="small" style="color:rgba(255,255,255,0.6); max-width:280px; line-height:1.7;">
                    Your go-to destination for beauty, skincare, and fashion. We believe every girl deserves to feel beautiful and confident.
                </p>
                <div class="d-flex gap-3 mt-3">
                    <a href="#" class="fs-5" title="Facebook"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="fs-5" title="Instagram"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="fs-5" title="TikTok"><i class="bi bi-tiktok"></i></a>
                </div>
            </div>
            <div class="col-6 col-lg-2">
                <h6>Shop</h6>
                <ul class="list-unstyled small">
                    <li class="mb-1"><a href="{{ route('products') }}">All Products</a></li>
                    <li class="mb-1"><a href="{{ route('cart') }}">My Cart</a></li>
                    <li class="mb-1"><a href="{{ route('checkout') }}">Checkout</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-2">
                <h6>Account</h6>
                <ul class="list-unstyled small">
                    <li class="mb-1"><a href="{{ route('login') }}">Login</a></li>
                    <li class="mb-1"><a href="{{ route('signup') }}">Sign Up</a></li>
                    <li class="mb-1"><a href="#">My Orders</a></li>
                </ul>
            </div>
            <div class="col-lg-4">
                <h6>Stay in the Loop 💌</h6>
                <p class="small mb-2" style="color:rgba(255,255,255,0.6);">Get exclusive deals and new arrivals straight to your inbox.</p>
                <div class="input-group">
                    <input type="email" class="form-control form-control-sm" placeholder="your@email.com" style="border-radius: 0.5rem 0 0 0.5rem; background:rgba(255,255,255,0.1); color:white; border:1px solid rgba(255,255,255,0.2);">
                    <button class="btn btn-sm btn-ps-signup" style="border-radius:0 0.5rem 0.5rem 0;" onclick="alert('Thank you for subscribing! 🌸')">
                        <i class="bi bi-send-fill"></i>
                    </button>
                </div>
            </div>
        </div>
        <hr class="footer-divider my-4">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center">
            <p class="small mb-1 mb-sm-0" style="color:rgba(255,255,255,0.45);">© {{ date('Y') }} Pink Shoppe Mati.</p>
            <p class="small" style="color:rgba(255,255,255,0.45);">Privacy · Terms · Returns</p>
        </div>
    </div>
</footer>

<!-- Toast Container -->
<div class="ps-toast-container" id="psToastContainer"></div>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// ---------- CART (localStorage) ----------
function getCart() {
    try { return JSON.parse(localStorage.getItem('psCart') || '[]'); } catch { return []; }
}
function saveCart(cart) { localStorage.setItem('psCart', JSON.stringify(cart)); }
function updateCartBadge() {
    const cart = getCart();
    const total = cart.reduce((s, i) => s + i.qty, 0);
    const badge = document.getElementById('cartBadge');
    if (badge) badge.textContent = total || 0;
}
function addToCart(id, name, price, img) {
    const cart = getCart();
    const idx = cart.findIndex(i => i.id === id);
    if (idx > -1) cart[idx].qty++;
    else cart.push({ id, name, price, img, qty: 1 });
    saveCart(cart);
    updateCartBadge();
    showToast('Added to Cart! 🛒', name + ' was added to your cart.', '💖');
}
updateCartBadge();

// ---------- TOAST ----------
function showToast(title, body, icon = '🌸') {
    const container = document.getElementById('psToastContainer');
    const toast = document.createElement('div');
    toast.className = 'ps-toast';
    toast.innerHTML = `
        <div class="ps-toast-icon">${icon}</div>
        <div>
            <div class="ps-toast-title">${title}</div>
            <div class="ps-toast-body">${body}</div>
        </div>`;
    container.appendChild(toast);
    setTimeout(() => {
        toast.classList.add('hiding');
        toast.addEventListener('animationend', () => toast.remove(), { once: true });
    }, 3200);
}

// ---------- SMOOTH SCROLL TO ABOUT ----------
function smoothToAbout(e) {
    e.preventDefault();
    document.getElementById('about-section').scrollIntoView({ behavior: 'smooth' });
}
</script>
@yield('scripts')
</body>
</html>
