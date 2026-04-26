@extends('layout')
@section('title', 'Login')

@section('content')

<section style="min-height:85vh; background:linear-gradient(135deg,#fff0f5 0%,#ffe4ec 60%,#ffd6e7 100%); display:flex; align-items:center; padding:3rem 0; position:relative; overflow:hidden;">
    <!-- Decorative blobs -->
    <div style="position:absolute;top:-20%;right:-10%;width:50vw;height:50vw;background:radial-gradient(circle,rgba(255,155,181,.25) 0%,transparent 70%);border-radius:50%;pointer-events:none;"></div>
    <div style="position:absolute;bottom:-20%;left:-10%;width:40vw;height:40vw;background:radial-gradient(circle,rgba(244,63,114,.15) 0%,transparent 70%);border-radius:50%;pointer-events:none;"></div>

    <div class="container position-relative" style="z-index:1;">
        <div class="row justify-content-center">
            <div class="col-sm-10 col-md-7 col-lg-5">
                <div class="text-center mb-4">
                    <a href="{{ route('home') }}" style="font-family:'Playfair Display',serif;font-size:2rem;font-weight:600;background:linear-gradient(135deg,#f43f72,#be1249);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;text-decoration:none;">
                        🌸 Pink Shoppe
                    </a>
                    <p class="text-muted mt-1" style="font-size:.9rem;">Welcome back, gorgeous! 💖</p>
                </div>

                <div class="ps-form-card">
                    <h4 class="fw-bold mb-1" style="color:#1f2937;">Sign In</h4>
                    <p class="text-muted mb-4" style="font-size:.85rem;">Enter your email and password to continue.</p>

                    <div id="loginAlert" class="d-none mb-3" style="background:#fff0f5;border:1px solid #ffc2d4;border-radius:.5rem;padding:.75rem 1rem;font-size:.85rem;color:#9d174d;"></div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold" style="color:#4b5563;">Email Address</label>
                        <input type="email" class="ps-input" placeholder="you@email.com" id="loginEmail">
                    </div>
                    <div class="mb-1">
                        <label class="form-label small fw-semibold" style="color:#4b5563;">Password</label>
                        <div class="position-relative">
                            <input type="password" class="ps-input" placeholder="••••••••" id="loginPass" style="padding-right:2.8rem;">
                            <button type="button" onclick="togglePass('loginPass',this)" style="position:absolute;right:.75rem;top:50%;transform:translateY(-50%);background:none;border:none;color:#9ca3af;cursor:pointer;font-size:1.1rem;">
                                <i class="bi bi-eye-slash-fill"></i>
                            </button>
                        </div>
                    </div>
                    <div class="text-end mb-4">
                        <a href="#" style="font-size:.8rem;color:#f43f72;text-decoration:none;" onclick="alert('Password reset link sent! (demo only) 📧')">Forgot password?</a>
                    </div>

                    <button class="btn-pink w-100 text-center d-block" onclick="handleLogin()">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
                    </button>

                    <div class="d-flex align-items-center gap-3 my-4">
                        <hr style="flex:1;border-color:#ffc2d4;">
                        <span style="font-size:.8rem;color:#9ca3af;">or continue with</span>
                        <hr style="flex:1;border-color:#ffc2d4;">
                    </div>

                    <div class="d-flex gap-3">
                        <button onclick="alert('Google sign-in coming soon! 🌐')" style="flex:1;padding:.6rem;border:1.5px solid #e5e7eb;border-radius:.5rem;background:white;cursor:pointer;font-size:.85rem;font-weight:500;display:flex;align-items:center;justify-content:center;gap:.5rem;transition:all .3s;" onmouseover="this.style.borderColor='#f43f72'" onmouseout="this.style.borderColor='#e5e7eb'">
                            🌐 Google
                        </button>
                        <button onclick="alert('Facebook sign-in coming soon! 📘')" style="flex:1;padding:.6rem;border:1.5px solid #e5e7eb;border-radius:.5rem;background:white;cursor:pointer;font-size:.85rem;font-weight:500;display:flex;align-items:center;justify-content:center;gap:.5rem;transition:all .3s;" onmouseover="this.style.borderColor='#4267B2'" onmouseout="this.style.borderColor='#e5e7eb'">
                            📘 Facebook
                        </button>
                    </div>

                    <p class="text-center mt-4 mb-0" style="font-size:.85rem;color:#6b7280;">
                        Don't have an account? <a href="{{ route('signup') }}" style="color:#f43f72;font-weight:600;text-decoration:none;">Sign Up</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@section('scripts')
<script>
function handleLogin() {
    const email = document.getElementById('loginEmail').value.trim();
    const pass  = document.getElementById('loginPass').value;
    const alert = document.getElementById('loginAlert');

    if (!email || !pass) {
        alert.textContent = '⚠️ Please fill in all fields.';
        alert.classList.remove('d-none');
        return;
    }
    // Simulate login
    alert.classList.add('d-none');
    showToast('Welcome back! 💖', 'You are now signed in.', '🌸');
    setTimeout(() => window.location.href = '{{ route("home") }}', 1800);
}

function togglePass(id, btn) {
    const input = document.getElementById(id);
    const icon  = btn.querySelector('i');
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'bi bi-eye-fill';
    } else {
        input.type = 'password';
        icon.className = 'bi bi-eye-slash-fill';
    }
}
</script>
@endsection
