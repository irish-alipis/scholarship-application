<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="{{ asset('backend/assets/images/brand-logos/toggle-dark.png') }}">
    <title>ScholarPath</title>
    <style>
*{box-sizing:border-box;margin:0;padding:0}
body{min-height:100vh;font-family:'Segoe UI','Inter','Helvetica Neue',Arial,sans-serif;color:#3d4663;background:#0a1a4a}
.bg{position:fixed;inset:0;z-index:0}.bg svg{width:100%;height:100%;display:block}
.wrap{position:relative;z-index:1;min-height:100vh;display:flex;padding:24px}
.hero img{height:46px;width:auto;display:block}
h1{font-size:2.4rem;line-height:1.15;letter-spacing:-.02em;font-weight:800}
p.lead{font-size:1.2rem;margin:14px 0 30px}
.actions{display:flex;gap:12px;flex-wrap:wrap}
.btn{display:inline-flex;align-items:center;justify-content:center;min-width:150px;padding:14px 26px;border-radius:12px;font-size:1rem;font-weight:700;text-decoration:none;border:1.5px solid transparent;transition:.15s ease}
.btn-primary{background:#0162e8;color:#fff;box-shadow:0 10px 24px rgba(1,98,232,.35)}.btn-primary:hover{background:#0150c0;transform:translateY(-1px)}
@media(max-width:560px){h1{font-size:1.9rem}.btn{flex:1}}
.wrap{align-items:center;padding-left:8vw}
.hero{max-width:520px}.hero img{margin-bottom:30px}h1{color:#0a1a4a;font-size:3rem}h1 span{color:#0162e8}p.lead{font-size:1.3rem}
.btn-ghost{background:#fff;color:#0a1a4a;border-color:#cfd8ea}.btn-ghost:hover{border-color:#0162e8;color:#0162e8}
@media(max-width:900px){.wrap{padding-left:24px}h1{font-size:2.2rem}}
    </style>
</head>
<body>
    {{-- Background picture (inline SVG, no image files needed) --}}
    <div class="bg" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1600 900" preserveAspectRatio="xMaxYMax slice">
<defs><linearGradient id="sk" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#d9ebff"/><stop offset="1" stop-color="#f7fbff"/></linearGradient>
<radialGradient id="gl"><stop offset="0" stop-color="#fff3b8" stop-opacity=".95"/><stop offset="1" stop-color="#fff3b8" stop-opacity="0"/></radialGradient></defs>
<rect width="1600" height="900" fill="url(#sk)"/>
<g fill="#fff" opacity=".9"><ellipse cx="300" cy="150" rx="110" ry="28"/><ellipse cx="380" cy="130" rx="70" ry="24"/><ellipse cx="1200" cy="110" rx="120" ry="26"/><ellipse cx="1290" cy="92" rx="70" ry="22"/></g>
<path d="M-100 760 C300 720 700 600 1000 510 S1400 450 1700 520 V900 H-100Z" fill="#9cc4ff"/>
<path d="M-100 800 C300 770 650 690 1000 610 S1400 570 1700 630 V900 H-100Z" fill="#5d97ee"/>
<path d="M-100 840 C300 820 650 760 1000 700 S1400 670 1700 710 V900 H-100Z" fill="#2a63d4"/>
<path d="M-100 880 C300 870 650 830 1000 780 S1400 760 1700 790 V900 H-100Z" fill="#0f3aa0"/>
<circle cx="1105" cy="455" r="150" fill="url(#gl)"/>
<path d="M1085 900 C920 850 1180 800 1060 740 C930 690 1160 650 1090 600 C1050 565 1130 540 1105 500 L1115 500 C1150 545 1080 565 1120 600 C1200 655 960 690 1085 735 C1230 790 980 850 1190 900Z" fill="#fff6dd"/>
<g fill="#fff" opacity=".95"><circle cx="1090" cy="860" r="6"/><circle cx="1085" cy="760" r="5"/><circle cx="1100" cy="650" r="4"/><circle cx="1108" cy="560" r="3.5"/></g>
<g transform="translate(1110 440)"><path d="M-34 0 L0 -15 L34 0 L0 15Z" fill="#0a1a4a"/><path d="M-19 10 V25 Q0 34 19 25 V10 L0 18Z" fill="#0a1a4a"/><path d="M30 2 V24" stroke="#ffc94d" stroke-width="3"/><circle cx="30" cy="26" r="4" fill="#ffc94d"/></g>
<g fill="#ffe27a"><path d="M1240 380 l4 11 11 4 -11 4 -4 11 -4 -11 -11 -4 11 -4z"/><path d="M980 400 l3 8 8 3 -8 3 -3 8 -3 -8 -8 -3 8 -3z"/><path d="M1320 520 l3 8 8 3 -8 3 -3 8 -3 -8 -8 -3 8 -3z"/></g>
</svg></div>

    <div class="wrap">
        <main class="hero">
            <img src="{{ asset('backend/assets/images/brand-logos/desktop-logo.png') }}" alt="ScholarPath">
            <h1>Apply for <span>Scholarship</span></h1>
            <p class="lead">Ready to apply?</p>
            <div class="actions">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-primary">Go to dashboard</a>
                @else
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn btn-primary">Register</a>
                    @endif
                    @if (Route::has('login'))
                        <a href="{{ route('login') }}" class="btn btn-ghost">Log in</a>
                    @endif
                @endauth
            </div>
        </main>
    </div>
</body>
</html>
