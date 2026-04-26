@extends('layout')
@section('title', 'Sign Up')

@section('content')

<section style="min-height:85vh; background:linear-gradient(135deg,#fff0f5 0%,#ffe4ec 60%,#ffd6e7 100%); display:flex; align-items:center; padding:3rem 0; position:relative; overflow:hidden;">
    <div style="position:absolute;top:-20%;right:-10%;width:50vw;height:50vw;background:radial-gradient(circle,rgba(255,155,181,.25) 0%,transparent 70%);border-radius:50%;pointer-events:none;"></div>
    <div style="position:absolute;bottom:-20%;left:-10%;width:40vw;height:40vw;background:radial-gradient(circle,rgba(244,63,114,.15) 0%,transparent 70%);border-radius:50%;pointer-events:none;"></div>

    <div class="container position-relative" style="z-index:1;">
        <div class="row justify-content-center">
            <div class="col-sm-10 col-md-8 col-lg-6">
                <div class="text-center mb-4">
                    <a href="{{ route('home') }}" style="font-family:'Playfair Display',serif;font-size:2rem;font-weight:600;background:linear-gradient(135deg,#f43f72,#be1249);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;text-decoration:none;">
                        🌸 Pink Shoppe
                    </a>
                    <p class="text-muted mt-1" style="font-size:.9rem;">Join our glow-up community! ✨</p>
                </div>

                <div class="ps-form-card">
                    <h4 class="fw-bold mb-1" style="color:#1f2937;">Create Account</h4>
                    <p class="text-muted mb-4" style="font-size:.85rem;">It's free and always will be. Start shopping in minutes!</p>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold" style="color:#4b5563;">First Name</label>
                            <input type="text" class="ps-input" placeholder="Maria" id="regFirst">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold" style="color:#4b5563;">Last Name</label>
                            <input type="text" class="ps-input" placeholder="Santos" id="regLast">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold" style="color:#4b5563;">Email Address</label>
                            <input type="email" class="ps-input" placeholder="you@email.com" id="regEmail">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold" style="color:#4b5563;">Phone Number</label>
                            <input type="tel" class="ps-input" placeholder="+63 9XX XXX XXXX" id="regPhone">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold" style="color:#4b5563;">Password</label>
                            <div class="position-relative">
                                <input type="password" class="ps-input" placeholder="Min. 8 characters" id="regPass" style="padding-right:2.8rem;" oninput="checkStrength()">
                                <button type="button" onclick="togglePass('regPass',this)" style="position:absolute;right:.75rem;top:50%;transform:translateY(-50%);background:none;border:none;color:#9ca3af;cursor:pointer;font-size:1.1rem;">
                                    <i class="bi bi-eye-slash-fill"></i>
                                </button>
                            </div>
                            <!-- Password strength bar -->
                            <div class="mt-1" style="height:4px;background:#e5e7eb;border-radius:2px;">
                                <div id="strengthBar" style="height:100%;border-radius:2px;width:0%;transition:all .4s;"></div>
                            </div>
                            <p id="strengthLabel" class="small mt-1 mb-0" style="color:#9ca3af;font-size:.75rem;"></p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold" style="color:#4b5563;">Confirm Password</label>
                            <div class="position-relative">
                                <input type="password" class="ps-input" placeholder="Re-enter password" id="regConfirm" style="padding-right:2.8rem;">
                                <button type="button" onclick="togglePass('regConfirm',this)" style="position:absolute;right:.75rem;top:50%;transform:translateY(-50%);background:none;border:none;color:#9ca3af;cursor:pointer;font-size:1.1rem;">
                                    <i class="bi bi-eye-slash-fill"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="d-flex gap-2 align-items-start">
                                <input type="checkbox" id="agreeTerms" style="margin-top:.2rem; accent-color:#f43f72;">
                                <label for="agreeTerms" style="font-size:.82rem;color:#4b5563;">
                                    I agree to Pink Shoppe's
                                    <a href="#" style="color:#f43f72;text-decoration:none;" onclick="alert('Terms of Service (demo only) 📋')">Terms of Service</a>
                                    and
                                    <a href="#" style="color:#f43f72;text-decoration:none;" onclick="alert('Privacy Policy (demo only) 🔒')">Privacy Policy</a>.
                                </label>
                            </div>
                        </div>
                    </div>

                    <div id="signupAlert" class="d-none mt-3" style="background:#fff0f5;border:1px solid #ffc2d4;border-radius:.5rem;padding:.75rem 1rem;font-size:.85rem;color:#9d174d;"></div>

                    <button class="btn-pink w-100 text-center d-block mt-4" onclick="handleSignup()">
                        <i class="bi bi-person-plus-fill me-2"></i>Create My Account
                    </button>

                    <div class="d-flex align-items-center gap-3 my-4">
                        <hr style="flex:1;border-color:#ffc2d4;">
                        <span style="font-size:.8rem;color:#9ca3af;">or sign up with</span>
                        <hr style="flex:1;border-color:#ffc2d4;">
                    </div>

                    <div class="d-flex gap-3">
                        <button onclick="alert('Google sign-up coming soon! 🌐')" style="flex:1;padding:.6rem;border:1.5px solid #e5e7eb;border-radius:.5rem;background:white;cursor:pointer;font-size:.85rem;font-weight:500;display:flex;align-items:center;justify-content:center;gap:.5rem;transition:all .3s;" onmouseover="this.style.borderColor='#f43f72'" onmouseout="this.style.borderColor='#e5e7eb'">
                            🌐 Google
                        </button>
                        <button onclick="alert('Facebook sign-up coming soon! 📘')" style="flex:1;padding:.6rem;border:1.5px solid #e5e7eb;border-radius:.5rem;background:white;cursor:pointer;font-size:.85rem;font-weight:500;display:flex;align-items:center;justify-content:center;gap:.5rem;transition:all .3s;" onmouseover="this.style.borderColor='#4267B2'" onmouseout="this.style.borderColor='#e5e7eb'">
                            📘 Facebook
                        </button>
                    </div>

                    <p class="text-center mt-4 mb-0" style="font-size:.85rem;color:#6b7280;">
                        Already have an account? <a href="{{ route('login') }}" style="color:#f43f72;font-weight:600;text-decoration:none;">Sign In</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@section('scripts')
<script>
function handleSignup() {
    const fields = ['regFirst','regLast','regEmail','regPhone','regPass','regConfirm'];
    const alertEl = document.getElementById('signupAlert');
    let missing = false;
    fields.forEach(id => {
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
    if (missing) { alertEl.textContent = '⚠️ Please fill in all fields.'; alertEl.classList.remove('d-none'); return; }
    if (document.getElementById('regPass').value !== document.getElementById('regConfirm').value) {
        alertEl.textContent = '🔑 Passwords do not match. Please try again.';
        alertEl.classList.remove('d-none');
        return;
    }
    if (!document.getElementById('agreeTerms').checked) {
        alertEl.textContent = '📋 Please agree to our Terms of Service and Privacy Policy.';
        alertEl.classList.remove('d-none');
        return;
    }
    alertEl.classList.add('d-none');
    showToast('Account Created! 🎉', 'Welcome to Pink Shoppe! Start shopping now.', '🌸');
    setTimeout(() => window.location.href = '{{ route("home") }}', 2000);
}

function togglePass(id, btn) {
    const input = document.getElementById(id);
    const icon  = btn.querySelector('i');
    input.type = input.type === 'password' ? 'text' : 'password';
    icon.className = input.type === 'text' ? 'bi bi-eye-fill' : 'bi bi-eye-slash-fill';
}

function checkStrength() {
    const val = document.getElementById('regPass').value;
    const bar = document.getElementById('strengthBar');
    const lbl = document.getElementById('strengthLabel');
    let score = 0;
    if (val.length >= 8)          score++;
    if (/[A-Z]/.test(val))        score++;
    if (/[0-9]/.test(val))        score++;
    if (/[^A-Za-z0-9]/.test(val)) score++;
    const levels = [
        { w:'0%',   c:'transparent', t:'' },
        { w:'25%',  c:'#ef4444',     t:'Weak' },
        { w:'50%',  c:'#f59e0b',     t:'Fair' },
        { w:'75%',  c:'#3b82f6',     t:'Good' },
        { w:'100%', c:'#16a34a',     t:'Strong 💪' },
    ];
    const l = levels[score];
    bar.style.width  = l.w;
    bar.style.background = l.c;
    lbl.textContent  = l.t;
    lbl.style.color  = l.c;
}
</script>
@endsection
