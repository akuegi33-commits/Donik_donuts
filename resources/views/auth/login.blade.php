<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login — Donik Donuts</title>
<link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
html,body{height:100%;font-family:'Poppins',sans-serif;-webkit-font-smoothing:antialiased}

.wrap{
    display:flex;
    height:100vh;
    overflow:hidden;
    background: linear-gradient(135deg, #fce4ec 0%, #fdf0f5 40%, #fff0f5 100%);
}

/* ── Kiri ── */
.panel-left{
    width:55%;
    display:flex;
    flex-direction:column;
    align-items:center;
    justify-content:center;
    padding:48px 56px;
    position:relative;
    overflow:hidden;
}

/* dekorasi blob */
.blob1{
    position:absolute;
    width:320px; height:320px;
    background:rgba(255,182,193,.35);
    border-radius:50%;
    top:-80px; left:-80px;
    filter:blur(60px);
    pointer-events:none;
}
.blob2{
    position:absolute;
    width:280px; height:280px;
    background:rgba(255,160,122,.2);
    border-radius:50%;
    bottom:-60px; right:40px;
    filter:blur(55px);
    pointer-events:none;
}

/* dekorasi garis-garis kecil */
.deco-line{
    position:absolute;
    width:28px; height:6px;
    border-radius:3px;
    pointer-events:none;
}

.panel-left .logo-wrap{
    position:relative;
    z-index:1;
    text-align:center;
    margin-bottom:20px;
}

.panel-left .brand-title{
    position:relative;
    z-index:1;
    text-align:center;
    margin-bottom:8px;
}

.panel-left .brand-title h1{
    font-family:'Nunito',sans-serif;
    font-size:48px;
    font-weight:900;
    line-height:1.1;
    letter-spacing:-1px;
}

.brand-title h1 .word1{ color:#3d2010; }
.brand-title h1 .word2{ color:#f06292; }

.panel-left .brand-sub{
    position:relative;
    z-index:1;
    text-align:center;
    font-family:'Nunito',sans-serif;
    font-size:17px;
    font-weight:700;
    color:#8d6e63;
    margin-bottom:10px;
}

.panel-left .brand-desc{
    position:relative;
    z-index:1;
    text-align:center;
    font-size:13px;
    color:#a1887f;
    margin-bottom:36px;
    line-height:1.6;
    max-width:320px;
}

.features{
    position:relative;
    z-index:1;
    display:flex;
    gap:20px;
    justify-content:center;
    flex-wrap:wrap;
    margin-bottom:36px;
}

.feat-item{
    display:flex;
    flex-direction:column;
    align-items:center;
    gap:6px;
    background:rgba(255,255,255,.65);
    border:1.5px solid rgba(255,182,193,.5);
    border-radius:16px;
    padding:14px 18px;
    min-width:110px;
    backdrop-filter:blur(6px);
}

.feat-item .feat-ico{
    font-size:22px;
    color:#f06292;
}

.feat-item .feat-txt{
    font-size:12px;
    font-weight:700;
    color:#5d4037;
    text-align:center;
}

.feat-item .feat-sub{
    font-size:10.5px;
    color:#a1887f;
    text-align:center;
    line-height:1.4;
}

.donut-img-wrap{
    position:relative;
    z-index:1;
    display:flex;
    justify-content:center;
}

/* SVG donut illustration */
.donut-svg-wrap{
    position:relative;
    z-index:1;
    display:flex;
    justify-content:center;
    gap:-20px;
}

/* ── Kanan: form ── */
.panel-right{
    flex:1;
    display:flex;
    align-items:center;
    justify-content:center;
    padding:40px 48px;
}

.form-box{
    width:100%;
    max-width:400px;
    background:#fff;
    border-radius:28px;
    padding:40px 36px;
    box-shadow:0 8px 40px rgba(240,98,146,.12), 0 2px 12px rgba(0,0,0,.06);
}

.form-box .donut-top{
    text-align:center;
    margin-bottom:16px;
}

.form-box .welcome{
    text-align:center;
    margin-bottom:28px;
}

.form-box .welcome h2{
    font-family:'Nunito',sans-serif;
    font-size:24px;
    font-weight:900;
    color:#3d2010;
    letter-spacing:-.3px;
    margin-bottom:6px;
}

.form-box .welcome p{
    font-size:13px;
    color:#9e9e9e;
}

.field{
    margin-bottom:16px;
}

.field label{
    display:flex;
    align-items:center;
    gap:6px;
    font-size:13px;
    font-weight:600;
    color:#5d4037;
    margin-bottom:7px;
}

.field label i{
    font-size:14px;
    color:#f06292;
}

.inp-wrap{
    position:relative;
    display:flex;
    align-items:center;
}

.inp-wrap .ico{
    position:absolute;
    left:14px;
    color:#bdbdbd;
    font-size:15px;
    pointer-events:none;
}

.inp-wrap input{
    width:100%;
    height:48px;
    padding:0 14px 0 42px;
    border:1.5px solid #f8bbd0;
    border-radius:12px;
    font-size:14px;
    font-family:'Poppins',inherit;
    color:#3d2010;
    background:#fff9fb;
    transition:border-color .15s, box-shadow .15s;
    outline:none;
}

.inp-wrap input::placeholder{ color:#bdbdbd; }

.inp-wrap input:focus{
    border-color:#f06292;
    box-shadow:0 0 0 3px rgba(240,98,146,.12);
    background:#fff;
}

.inp-wrap .eye-btn{
    position:absolute;
    right:12px;
    background:none;
    border:none;
    cursor:pointer;
    color:#bdbdbd;
    font-size:15px;
    padding:4px;
    line-height:1;
    transition:color .15s;
}
.inp-wrap .eye-btn:hover{ color:#f06292; }

.remember-row{
    display:flex;
    align-items:center;
    justify-content:space-between;
    margin-bottom:22px;
}

.remember-left{
    display:flex;
    align-items:center;
    gap:7px;
}

.remember-left input[type="checkbox"]{
    width:16px; height:16px;
    accent-color:#f06292;
    cursor:pointer;
}

.remember-left label{
    font-size:12.5px;
    color:#9e9e9e;
    cursor:pointer;
}

.forgot-link{
    font-size:12.5px;
    color:#f06292;
    font-weight:600;
    text-decoration:none;
}
.forgot-link:hover{ text-decoration:underline; }

.btn-login{
    width:100%;
    height:50px;
    background: linear-gradient(135deg, #f06292 0%, #e91e8c 100%);
    color:#fff;
    border:none;
    border-radius:14px;
    font-size:15px;
    font-weight:700;
    font-family:'Nunito',sans-serif;
    cursor:pointer;
    transition:opacity .15s, transform .1s;
    display:flex;
    align-items:center;
    justify-content:center;
    gap:8px;
    letter-spacing:.2px;
    box-shadow:0 4px 16px rgba(240,98,146,.4);
}

.btn-login:hover{ opacity:.9; }
.btn-login:active{ transform:scale(.98); }

.divider{
    display:flex;
    align-items:center;
    gap:12px;
    margin:18px 0;
}

.divider::before,.divider::after{
    content:'';
    flex:1;
    height:1px;
    background:#f8bbd0;
}

.divider span{
    font-size:12px;
    color:#bdbdbd;
}

.btn-qris{
    width:100%;
    height:48px;
    background:#fff;
    color:#5d4037;
    border:1.5px solid #f8bbd0;
    border-radius:14px;
    font-size:14px;
    font-weight:700;
    font-family:'Nunito',sans-serif;
    cursor:pointer;
    transition:border-color .15s, background .15s;
    display:flex;
    align-items:center;
    justify-content:center;
    gap:8px;
}

.btn-qris:hover{
    border-color:#f06292;
    background:#fff9fb;
}

.err-box{
    background:#fce4ec;
    border:1px solid #f48fb1;
    border-radius:10px;
    padding:10px 14px;
    font-size:13px;
    color:#c62828;
    margin-bottom:18px;
    display:flex;
    align-items:center;
    gap:8px;
}

.footer-note{
    margin-top:22px;
    text-align:center;
    font-size:12px;
    color:#bdbdbd;
    display:flex;
    align-items:center;
    justify-content:center;
    gap:4px;
}
.footer-note i{ color:#f06292; font-size:12px; }

/* responsive */
@media(max-width:900px){
    .panel-left{ width:50%; padding:36px 32px; }
    .brand-title h1{ font-size:36px; }
}
@media(max-width:768px){
    .wrap{ flex-direction:column; overflow:auto; }
    .panel-left{ width:100%; min-height:auto; padding:40px 24px 32px; }
    .panel-right{ padding:0 24px 40px; }
    .form-box{ max-width:100%; }
}
</style>
</head>
<body>
<div class="wrap">

    {{-- ── Panel Kiri ── --}}
    <div class="panel-left">
        <div class="blob1"></div>
        <div class="blob2"></div>

        {{-- Logo Dark Circle Style --}}
        <div class="logo-wrap">
            <svg width="110" height="110" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                <!-- Background hitam -->
                <circle cx="50" cy="50" r="50" fill="#2b2b2b"/>
                <circle cx="50" cy="50" r="47" fill="none" stroke="#ffffff" stroke-width="1.2"/>
                <!-- Sprinkle warna-warni -->
                <rect x="14" y="30" width="7" height="2.5" rx="1.25" fill="#ec4899" transform="rotate(-45 14 30)"/>
                <rect x="22" y="15" width="7" height="2.5" rx="1.25" fill="#22c55e" transform="rotate(-20 22 15)"/>
                <rect x="40" y="10" width="7" height="2.5" rx="1.25" fill="#f59e0b" transform="rotate(10 40 10)"/>
                <rect x="60" y="8" width="7" height="2.5" rx="1.25" fill="#3b82f6" transform="rotate(30 60 8)"/>
                <rect x="78" y="18" width="7" height="2.5" rx="1.25" fill="#ec4899" transform="rotate(-15 78 18)"/>
                <rect x="85" y="38" width="7" height="2.5" rx="1.25" fill="#22c55e" transform="rotate(50 85 38)"/>
                <rect x="83" y="62" width="7" height="2.5" rx="1.25" fill="#f59e0b" transform="rotate(-30 83 62)"/>
                <rect x="72" y="80" width="7" height="2.5" rx="1.25" fill="#a855f7" transform="rotate(20 72 80)"/>
                <rect x="52" y="88" width="7" height="2.5" rx="1.25" fill="#ec4899" transform="rotate(-10 52 88)"/>
                <rect x="30" y="85" width="7" height="2.5" rx="1.25" fill="#3b82f6" transform="rotate(40 30 85)"/>
                <rect x="12" y="68" width="7" height="2.5" rx="1.25" fill="#22c55e" transform="rotate(-35 12 68)"/>
                <rect x="8" y="48" width="7" height="2.5" rx="1.25" fill="#f59e0b" transform="rotate(15 8 48)"/>
                <!-- Teks melingkar -->
                <path id="topArcLogin" d="M 50,50 m -38,0 a 38,38 0 1,1 76,0" fill="none"/>
                <text font-family="Arial Black,sans-serif" font-weight="900" font-size="9.5" fill="#ffffff" letter-spacing="2">
                    <textPath href="#topArcLogin" startOffset="4%">DONAT KENTANG PREMIUM</textPath>
                </text>
                <!-- Donut body -->
                <circle cx="50" cy="45" r="20" fill="#f5b800"/>
                <circle cx="50" cy="45" r="20" fill="url(#glazeGradLogin)" opacity=".9"/>
                <!-- Lubang -->
                <circle cx="50" cy="45" r="7" fill="#2b2b2b"/>
                <!-- Highlight -->
                <ellipse cx="43" cy="36" rx="6" ry="3.5" fill="rgba(255,255,255,.35)" transform="rotate(-20 43 36)"/>
                <!-- Sprinkle donut -->
                <rect x="36" y="34" width="6" height="2" rx="1" fill="#ec4899" transform="rotate(-20 36 34)"/>
                <rect x="52" y="30" width="6" height="2" rx="1" fill="#3b82f6" transform="rotate(15 52 30)"/>
                <rect x="61" y="38" width="6" height="2" rx="1" fill="#22c55e" transform="rotate(-10 61 38)"/>
                <rect x="56" y="52" width="6" height="2" rx="1" fill="#f59e0b" transform="rotate(30 56 52)"/>
                <rect x="38" y="53" width="6" height="2" rx="1" fill="#a855f7" transform="rotate(-25 38 53)"/>
                <circle cx="45" cy="38" r="1.2" fill="#c2185b"/>
                <circle cx="55" cy="36" r="1.2" fill="#c2185b"/>
                <circle cx="60" cy="45" r="1.2" fill="#c2185b"/>
                <circle cx="53" cy="53" r="1.2" fill="#c2185b"/>
                <circle cx="41" cy="50" r="1.2" fill="#c2185b"/>
                <!-- Teks DON.IK -->
                <text x="50" y="75" text-anchor="middle" font-family="Arial Black,sans-serif" font-weight="900" font-size="8" fill="url(#donikGradLogin)">DON.IK</text>
                <text x="50" y="82" text-anchor="middle" font-family="Arial,sans-serif" font-weight="400" font-size="4" fill="rgba(255,255,255,.5)" letter-spacing="1.5">GRUP</text>
                <defs>
                    <linearGradient id="glazeGradLogin" x1="30" y1="30" x2="70" y2="60" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#f8bbd0"/>
                        <stop offset="100%" stop-color="#e91e8c"/>
                    </linearGradient>
                    <linearGradient id="donikGradLogin" x1="30" y1="70" x2="70" y2="80" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#a855f7"/>
                        <stop offset="50%" stop-color="#ffffff"/>
                        <stop offset="100%" stop-color="#3b82f6"/>
                    </linearGradient>
                </defs>
            </svg>
        </div>

        {{-- Brand --}}
        <div class="brand-title">
            <h1><span class="word1">Donik </span><span class="word2">Donuts</span></h1>
        </div>
        <div class="brand-sub">Manisnya Bikin Happy</div>
        <div class="brand-desc">Sistem Kasir Modern untuk<br>bisnis Donut Anda</div>

        {{-- Features --}}
        <div class="features">
            <div class="feat-item">
                <div class="feat-ico"><i class="bi bi-graph-up-arrow"></i></div>
                <div class="feat-txt">Kasir Cepat</div>
                <div class="feat-sub">Proses transaksi lebih cepat</div>
            </div>
            <div class="feat-item">
                <div class="feat-ico"><i class="bi bi-bar-chart-fill"></i></div>
                <div class="feat-txt">Laporan Real-time</div>
                <div class="feat-sub">Pantau penjualan kapan saja</div>
            </div>
            <div class="feat-item">
                <div class="feat-ico"><i class="bi bi-qr-code-scan"></i></div>
                <div class="feat-txt">QRIS Terintegrasi</div>
                <div class="feat-sub">Terima pembayaran digital</div>
            </div>
        </div>

        {{-- Donut Illustration (SVG) --}}
        <div style="position:relative;z-index:1;display:flex;gap:12px;align-items:flex-end;">
            {{-- Donut Coklat --}}
            <svg width="110" height="110" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
                <ellipse cx="50" cy="55" rx="44" ry="10" fill="rgba(0,0,0,.08)"/>
                <circle cx="50" cy="48" r="38" fill="#6d3c1b"/>
                <circle cx="50" cy="48" r="30" fill="#3e1f0a"/>
                <circle cx="50" cy="48" r="12" fill="#fce4ec"/>
                <!-- sprinkle -->
                <rect x="30" y="28" width="10" height="4" rx="2" fill="#f06292" transform="rotate(-30 30 28)"/>
                <rect x="55" y="22" width="10" height="4" rx="2" fill="#42a5f5" transform="rotate(20 55 22)"/>
                <rect x="68" y="40" width="10" height="4" rx="2" fill="#66bb6a" transform="rotate(-10 68 40)"/>
                <rect x="58" y="62" width="10" height="4" rx="2" fill="#ffca28" transform="rotate(35 58 62)"/>
                <rect x="30" y="62" width="10" height="4" rx="2" fill="#f06292" transform="rotate(-20 30 62)"/>
                <rect x="18" y="45" width="10" height="4" rx="2" fill="#ab47bc" transform="rotate(10 18 45)"/>
            </svg>
            {{-- Donut Pink --}}
            <svg width="130" height="130" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg" style="margin-bottom:8px">
                <ellipse cx="50" cy="57" rx="44" ry="10" fill="rgba(0,0,0,.08)"/>
                <circle cx="50" cy="48" r="38" fill="#f8bbd0"/>
                <circle cx="50" cy="48" r="30" fill="#c2185b"/>
                <!-- glaze drips -->
                <path d="M25 35 Q22 50 28 55 Q22 48 20 38 Z" fill="#f48fb1" opacity=".7"/>
                <path d="M70 32 Q75 48 68 56 Q76 46 78 36 Z" fill="#f48fb1" opacity=".7"/>
                <path d="M50 20 Q58 18 60 28 Q52 22 44 26 Q46 18 50 20 Z" fill="#f48fb1" opacity=".7"/>
                <circle cx="50" cy="48" r="12" fill="#fce4ec"/>
                <!-- sprinkle -->
                <rect x="32" y="30" width="10" height="4" rx="2" fill="#f06292" transform="rotate(-25 32 30)"/>
                <rect x="58" y="25" width="10" height="4" rx="2" fill="#42a5f5" transform="rotate(15 58 25)"/>
                <rect x="70" y="45" width="10" height="4" rx="2" fill="#66bb6a" transform="rotate(-15 70 45)"/>
                <rect x="55" y="65" width="10" height="4" rx="2" fill="#ffca28" transform="rotate(30 55 65)"/>
                <rect x="28" y="62" width="10" height="4" rx="2" fill="#ff7043" transform="rotate(-25 28 62)"/>
                <!-- blink -->
                <line x1="78" y1="22" x2="78" y2="28" stroke="#ffca28" stroke-width="2" stroke-linecap="round"/>
                <line x1="75" y1="25" x2="81" y2="25" stroke="#ffca28" stroke-width="2" stroke-linecap="round"/>
            </svg>
        </div>
    </div>

    {{-- ── Panel Kanan ── --}}
    <div class="panel-right">
        <div class="form-box">

            {{-- Donut icon top - tetap pink style --}}
            <div class="donut-top">
                <svg width="72" height="72" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="50" cy="50" r="38" fill="#f8bbd0"/>
                    <circle cx="50" cy="50" r="30" fill="#e91e8c"/>
                    <path d="M25 37 Q22 52 28 57 Q21 50 20 40 Z" fill="#f48fb1" opacity=".8"/>
                    <path d="M70 34 Q76 50 69 58 Q77 48 78 38 Z" fill="#f48fb1" opacity=".8"/>
                    <path d="M50 22 Q58 20 61 30 Q53 24 43 28 Q46 20 50 22Z" fill="#f48fb1" opacity=".8"/>
                    <circle cx="50" cy="50" r="12" fill="#fce4ec"/>
                    <rect x="32" y="32" width="9" height="3.5" rx="1.75" fill="#42a5f5" transform="rotate(-20 32 32)"/>
                    <rect x="58" y="28" width="9" height="3.5" rx="1.75" fill="#66bb6a" transform="rotate(15 58 28)"/>
                    <rect x="68" y="48" width="9" height="3.5" rx="1.75" fill="#ffca28" transform="rotate(-10 68 48)"/>
                    <rect x="55" y="66" width="9" height="3.5" rx="1.75" fill="#f06292" transform="rotate(30 55 66)"/>
                    <rect x="28" y="63" width="9" height="3.5" rx="1.75" fill="#ab47bc" transform="rotate(-25 28 63)"/>
                    <line x1="82" y1="24" x2="82" y2="30" stroke="#ffca28" stroke-width="2.5" stroke-linecap="round"/>
                    <line x1="79" y1="27" x2="85" y2="27" stroke="#ffca28" stroke-width="2.5" stroke-linecap="round"/>
                </svg>
            </div>

            <div class="welcome">
                <h2>Selamat Datang</h2>
                <p>Masuk ke akun Donik Donuts untuk melanjutkan</p>
            </div>

            @if($errors->any())
            <div class="err-box">
                <i class="bi bi-exclamation-circle-fill"></i>
                {{ $errors->first() }}
            </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="field">
                    <label for="email"><i class="bi bi-envelope-fill"></i> Email</label>
                    <div class="inp-wrap">
                        <i class="bi bi-envelope ico"></i>
                        <input type="email" id="email" name="email"
                               value="{{ old('email') }}"
                               placeholder="admin@donikdonuts.com"
                               required autofocus>
                    </div>
                </div>

                <div class="field">
                    <label for="password"><i class="bi bi-lock-fill"></i> Password</label>
                    <div class="inp-wrap">
                        <i class="bi bi-lock ico"></i>
                        <input type="password" id="password" name="password"
                               placeholder="Masukkan password Anda"
                               required>
                        <button type="button" class="eye-btn" onclick="togglePwd()">
                            <i class="bi bi-eye" id="eyeIco"></i>
                        </button>
                    </div>
                </div>

                <div class="remember-row">
                    <div class="remember-left">
                        <input type="checkbox" id="remember" name="remember">
                        <label for="remember">Ingat saya di perangkat ini</label>
                    </div>
                    <a href="#" class="forgot-link">Lupa password?</a>
                </div>

                <button type="submit" class="btn-login">
                    <i class="bi bi-box-arrow-in-right"></i>
                    Masuk
                </button>
            </form>

            <div class="divider"><span>atau</span></div>

            <button type="button" class="btn-qris">
                <i class="bi bi-qr-code-scan"></i>
                Login dengan QRIS
            </button>

            <div class="footer-note">
                <i class="bi bi-suit-heart-fill"></i>
                {{ date('Y') }} Donik Donuts. All rights reserved.
            </div>
        </div>
    </div>

</div>

<script>
function togglePwd() {
    var inp = document.getElementById('password');
    var ico = document.getElementById('eyeIco');
    if (inp.type === 'password') {
        inp.type = 'text';
        ico.className = 'bi bi-eye-slash';
    } else {
        inp.type = 'password';
        ico.className = 'bi bi-eye';
    }
}
</script>
</body>
</html>
