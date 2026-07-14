@extends('layouts.guest')
@section('title', 'NovaCare — Advanced Healthcare')

@section('content')
<style>
/* ─── Reset & Base ─── */
*{box-sizing:border-box;margin:0;padding:0}
:root{
  --blue:#2563eb;--purple:#7c3aed;--teal:#0d9488;
  --dark:#0a0f1e;--card:#ffffff;
}

/* ─── Animations ─── */
@keyframes float{0%,100%{transform:translateY(0)}50%{transform:translateY(-14px)}}
@keyframes fadeUp{from{opacity:0;transform:translateY(30px)}to{opacity:1;transform:translateY(0)}}
@keyframes slideLeft{from{opacity:0;transform:translateX(-40px)}to{opacity:1;transform:translateX(0)}}
@keyframes slideRight{from{opacity:0;transform:translateX(40px)}to{opacity:1;transform:translateX(0)}}
@keyframes pulse{0%,100%{transform:scale(1);opacity:.7}50%{transform:scale(1.15);opacity:1}}
@keyframes spin{from{transform:rotate(0deg)}to{transform:rotate(360deg)}}
@keyframes gradMove{0%{background-position:0% 50%}50%{background-position:100% 50%}100%{background-position:0% 50%}}
@keyframes blink{0%,100%{opacity:1}50%{opacity:0}}
@keyframes countUp{from{opacity:0;transform:scale(0.5)}to{opacity:1;transform:scale(1)}}
@keyframes shimmer{0%{background-position:-200% 0}100%{background-position:200% 0}}
@keyframes orbit{from{transform:rotate(0deg) translateX(120px) rotate(0deg)}to{transform:rotate(360deg) translateX(120px) rotate(-360deg)}}

/* ─── Reveal on scroll ─── */
.reveal{opacity:0;transform:translateY(40px);transition:opacity .7s ease,transform .7s ease}
.reveal.visible{opacity:1;transform:translateY(0)}
.reveal-left{opacity:0;transform:translateX(-50px);transition:opacity .7s ease,transform .7s ease}
.reveal-left.visible{opacity:1;transform:translateX(0)}
.reveal-right{opacity:0;transform:translateX(50px);transition:opacity .7s ease,transform .7s ease}
.reveal-right.visible{opacity:1;transform:translateX(0)}

/* ─── Navbar ─── */
.navbar{
  position:fixed;top:0;left:0;right:0;z-index:1000;
  padding:0 2rem;height:70px;display:flex;align-items:center;justify-content:space-between;
  transition:all .4s ease;
}
.navbar.solid{background:rgba(10,15,30,0.95);backdrop-filter:blur(20px);border-bottom:1px solid rgba(255,255,255,0.06);box-shadow:0 4px 30px rgba(0,0,0,0.3)}
.nav-logo{display:flex;align-items:center;gap:12px;text-decoration:none}
.nav-logo-icon{width:42px;height:42px;background:linear-gradient(135deg,#2563eb,#7c3aed);border-radius:12px;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 15px rgba(37,99,235,0.4)}
.nav-links{display:flex;gap:32px}
.nav-links a{color:rgba(255,255,255,0.75);text-decoration:none;font-size:.875rem;font-weight:500;transition:color .2s}
.nav-links a:hover{color:#fff}
.nav-cta{display:flex;gap:12px;align-items:center}
.btn-nav-outline{padding:8px 20px;border:1.5px solid rgba(255,255,255,0.25);border-radius:10px;color:#fff;text-decoration:none;font-size:.85rem;font-weight:600;transition:all .2s}
.btn-nav-outline:hover{background:rgba(255,255,255,0.1)}
.btn-nav-solid{padding:9px 22px;background:linear-gradient(135deg,#2563eb,#7c3aed);border-radius:10px;color:#fff;text-decoration:none;font-size:.85rem;font-weight:700;box-shadow:0 4px 15px rgba(37,99,235,0.35);transition:all .2s}
.btn-nav-solid:hover{transform:translateY(-1px);box-shadow:0 6px 20px rgba(37,99,235,0.5)}

/* ─── Hero ─── */
.hero{
  min-height:100vh;display:flex;align-items:center;position:relative;overflow:hidden;
  background:linear-gradient(135deg,#020617 0%,#0a0f2e 40%,#0d1b4b 70%,#1e1b4b 100%);
  background-size:400% 400%;animation:gradMove 12s ease infinite;
}
.hero-particles{position:absolute;inset:0;overflow:hidden}
.particle{position:absolute;border-radius:50%;animation:float ease-in-out infinite}
.hero-content{position:relative;z-index:2;max-width:1280px;margin:0 auto;padding:100px 2rem 60px;display:grid;grid-template-columns:1fr 1fr;gap:80px;align-items:center}
.hero-badge{display:inline-flex;align-items:center;gap:8px;padding:8px 18px;background:rgba(37,99,235,0.15);border:1px solid rgba(37,99,235,0.3);border-radius:999px;color:#93c5fd;font-size:.75rem;font-weight:600;letter-spacing:.08em;text-transform:uppercase;margin-bottom:28px}
.live-dot{width:7px;height:7px;background:#22c55e;border-radius:50%;animation:pulse 2s infinite}
.hero-title{font-size:clamp(2.8rem,5vw,4.2rem);font-weight:900;line-height:1.05;color:#fff;margin-bottom:24px;letter-spacing:-.02em}
.hero-title .accent{background:linear-gradient(135deg,#60a5fa 0%,#a78bfa 50%,#34d399 100%);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text}
.hero-sub{font-size:1.1rem;color:rgba(255,255,255,0.65);line-height:1.7;margin-bottom:40px;max-width:480px}
.hero-btns{display:flex;gap:16px;flex-wrap:wrap;margin-bottom:50px}
.btn-hero-primary{padding:16px 32px;background:linear-gradient(135deg,#2563eb,#7c3aed);border-radius:14px;color:#fff;text-decoration:none;font-weight:700;font-size:1rem;box-shadow:0 8px 25px rgba(37,99,235,0.4);transition:all .3s;display:inline-flex;align-items:center;gap:8px}
.btn-hero-primary:hover{transform:translateY(-3px);box-shadow:0 12px 35px rgba(37,99,235,0.55)}
.btn-hero-secondary{padding:16px 32px;border:2px solid rgba(255,255,255,0.2);border-radius:14px;color:#fff;text-decoration:none;font-weight:600;font-size:1rem;transition:all .3s;display:inline-flex;align-items:center;gap:8px}
.btn-hero-secondary:hover{background:rgba(255,255,255,0.08);border-color:rgba(255,255,255,0.4)}
.hero-trust{display:flex;gap:24px;align-items:center}
.trust-item{display:flex;align-items:center;gap:8px;font-size:.8rem;color:rgba(255,255,255,0.55)}
.trust-divider{width:1px;height:20px;background:rgba(255,255,255,0.15)}

/* ─── Hero Image Side ─── */
.hero-visual{position:relative}
.hero-img-wrap{position:relative;border-radius:24px;overflow:hidden;box-shadow:0 30px 80px rgba(0,0,0,0.5)}
.hero-img-wrap img{width:100%;height:460px;object-fit:cover;display:block}
.hero-img-wrap::before{content:'';position:absolute;inset:0;background:linear-gradient(to bottom,transparent 50%,rgba(2,6,23,0.7));z-index:1}
.hero-float-card{position:absolute;background:rgba(255,255,255,0.1);backdrop-filter:blur(20px);border:1px solid rgba(255,255,255,0.2);border-radius:16px;padding:14px 18px;z-index:2;display:flex;align-items:center;gap:12px}
.hero-float-card.card-1{top:24px;left:-40px;animation:float 4s ease-in-out infinite}
.hero-float-card.card-2{bottom:40px;right:-30px;animation:float 5s ease-in-out infinite .5s}
.float-icon{width:40px;height:40px;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0}
.float-text p{font-size:.7rem;color:rgba(255,255,255,.6);margin-bottom:2px}
.float-text strong{font-size:.9rem;color:#fff;font-weight:700}

/* ─── Stats Strip ─── */
.stats-strip{background:#fff;padding:50px 2rem;box-shadow:0 -4px 30px rgba(0,0,0,.06)}
.stats-grid{max-width:1000px;margin:0 auto;display:grid;grid-template-columns:repeat(4,1fr);gap:2rem}
.stat-item{text-align:center}
.stat-num{font-size:2.8rem;font-weight:900;background:linear-gradient(135deg,#2563eb,#7c3aed);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;line-height:1;display:block}
.stat-label{font-size:.85rem;color:#64748b;margin-top:6px;font-weight:500}

/* ─── Section Header ─── */
.sec-header{text-align:center;margin-bottom:64px}
.sec-badge{display:inline-flex;align-items:center;gap:6px;padding:7px 16px;background:#eff6ff;border:1px solid #bfdbfe;border-radius:999px;color:#2563eb;font-size:.72rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase;margin-bottom:18px}
.sec-title{font-size:clamp(1.8rem,3.5vw,2.6rem);font-weight:800;color:#0f172a;line-height:1.2;margin-bottom:14px;letter-spacing:-.02em}
.sec-sub{color:#64748b;max-width:560px;margin:0 auto;line-height:1.7;font-size:1.05rem}

/* ─── Service Cards ─── */
.services-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:24px}
.svc-card{background:#fff;border-radius:20px;padding:28px;border:1px solid #f1f5f9;transition:all .3s;cursor:default;position:relative;overflow:hidden}
.svc-card::before{content:'';position:absolute;inset:0;background:linear-gradient(135deg,var(--c1,.1),var(--c2,.05));opacity:0;transition:opacity .3s}
.svc-card:hover{transform:translateY(-6px);box-shadow:0 20px 50px rgba(0,0,0,.1);border-color:transparent}
.svc-card:hover::before{opacity:1}
.svc-icon{width:54px;height:54px;border-radius:15px;display:flex;align-items:center;justify-content:center;margin-bottom:22px;position:relative}
.svc-card h3{font-size:1.15rem;font-weight:700;color:#0f172a;margin-bottom:8px}
.svc-card p{font-size:.875rem;color:#64748b;line-height:1.65;margin-bottom:20px}
.svc-footer{display:flex;align-items:center;justify-content:space-between}
.svc-price{font-size:1.3rem;font-weight:800;color:#0f172a}
.svc-price span{font-size:.75rem;font-weight:400;color:#94a3b8}

/* ─── Doctor Cards ─── */
.doctors-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:24px}
.doc-card{background:#fff;border-radius:20px;overflow:hidden;border:1px solid #f1f5f9;transition:all .35s;position:relative}
.doc-card:hover{transform:translateY(-8px);box-shadow:0 25px 60px rgba(0,0,0,.12)}
.doc-cover{height:100px;position:relative}
.doc-avatar{width:80px;height:80px;border-radius:50%;border:4px solid #fff;box-shadow:0 4px 20px rgba(0,0,0,.15);position:absolute;bottom:-40px;left:50%;transform:translateX(-50%);overflow:hidden;display:flex;align-items:center;justify-content:center;font-size:1.5rem;font-weight:800}
.doc-body{padding:52px 24px 24px;text-align:center}
.doc-name{font-size:1.05rem;font-weight:700;color:#0f172a;margin-bottom:4px}
.doc-spec{font-size:.8rem;font-weight:600;margin-bottom:4px}
.doc-exp{font-size:.75rem;color:#94a3b8;margin-bottom:12px}
.doc-stars{display:flex;justify-content:center;gap:2px;margin-bottom:16px}
.doc-fee{font-size:.85rem;color:#64748b;margin-bottom:16px}
.doc-btn{display:block;width:100%;padding:10px;border-radius:10px;text-align:center;text-decoration:none;font-weight:700;font-size:.875rem;transition:all .2s;color:#fff}
.doc-btn:hover{opacity:.85;transform:scale(.98)}

/* ─── Feature Section ─── */
.feature-row{display:grid;grid-template-columns:1fr 1fr;gap:80px;align-items:center;margin-bottom:100px}
.feature-row.reverse{direction:rtl}.feature-row.reverse>*{direction:ltr}
.feature-img{border-radius:24px;overflow:hidden;box-shadow:0 20px 60px rgba(0,0,0,.12);position:relative}
.feature-img img{width:100%;height:380px;object-fit:cover;display:block;transition:transform .6s}
.feature-img:hover img{transform:scale(1.03)}
.feature-label{font-size:.7rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:#2563eb;margin-bottom:12px;display:block}
.feature-title{font-size:2rem;font-weight:800;color:#0f172a;line-height:1.2;margin-bottom:16px;letter-spacing:-.02em}
.feature-text{color:#64748b;line-height:1.75;margin-bottom:28px;font-size:1rem}
.feature-list{list-style:none;space:4px}
.feature-list li{display:flex;align-items:center;gap:10px;font-size:.9rem;color:#475569;margin-bottom:12px}
.feature-check{width:22px;height:22px;border-radius:6px;background:#eff6ff;display:flex;align-items:center;justify-content:center;flex-shrink:0}

/* ─── CTA ─── */
.cta-section{position:relative;padding:100px 2rem;overflow:hidden;text-align:center}
.cta-section::before{content:'';position:absolute;inset:0;background:linear-gradient(135deg,#020617 0%,#0a0f2e 40%,#1e1b4b 100%)}
.cta-content{position:relative;z-index:1;max-width:680px;margin:0 auto}

/* ─── Footer ─── */
.footer{background:#020617;color:#94a3b8;padding:72px 2rem 32px}
.footer-grid{max-width:1200px;margin:0 auto;display:grid;grid-template-columns:2fr 1fr 1fr 1fr;gap:48px;margin-bottom:60px}
.footer-brand p{font-size:.875rem;line-height:1.7;margin-top:16px;color:#475569;max-width:300px}
.footer-col h4{color:#e2e8f0;font-size:.875rem;font-weight:700;margin-bottom:20px;letter-spacing:.03em}
.footer-col a{display:block;color:#64748b;text-decoration:none;font-size:.85rem;margin-bottom:10px;transition:color .2s}
.footer-col a:hover{color:#93c5fd}
.footer-bottom{max-width:1200px;margin:0 auto;display:flex;justify-content:space-between;align-items:center;padding-top:32px;border-top:1px solid #0f172a;font-size:.8rem}

@media(max-width:900px){
  .hero-content{grid-template-columns:1fr;gap:40px}
  .hero-visual{display:none}
  .stats-grid{grid-template-columns:repeat(2,1fr)}
  .feature-row{grid-template-columns:1fr}
  .footer-grid{grid-template-columns:1fr 1fr}
  .nav-links{display:none}
}
@media(max-width:600px){
  .stats-grid{grid-template-columns:repeat(2,1fr)}
  .footer-grid{grid-template-columns:1fr}
  .footer-bottom{flex-direction:column;gap:12px;text-align:center}
}
</style>

{{-- ════════════════ NAVBAR ════════════════ --}}
<nav class="navbar" id="navbar">
    <div style="max-width:1280px;width:100%;margin:0 auto;display:flex;align-items:center;justify-content:space-between">
        <a href="{{ route('home') }}" class="nav-logo">
            <img src="{{ asset('images/novacare-logo-white.svg') }}" alt="NovaCare" style="height:52px">
        </a>
        <nav class="nav-links">
            <a href="#services">Services</a>
            <a href="#doctors">Doctors</a>
            <a href="#features">About</a>
            <a href="#contact-info">Contact</a>
        </nav>
        <div class="nav-cta">
            @auth
                <a href="{{ route('dashboard') }}" class="btn-nav-solid">Dashboard →</a>
            @else
                <a href="{{ route('login') }}" class="btn-nav-outline">Login</a>
                <a href="{{ route('register') }}" class="btn-nav-solid">Sign Up</a>
            @endauth
        </div>
    </div>
</nav>

{{-- ════════════════ HERO ════════════════ --}}
<section class="hero">
    {{-- Particles --}}
    <div class="hero-particles" id="particles"></div>

    <div class="hero-content">
        {{-- Left --}}
        <div style="animation:fadeUp .9s ease both">
            <div class="hero-badge">
                <span class="live-dot"></span>
                Now Accepting New Patients · Jordan
            </div>
            <h1 class="hero-title">
                Advanced <span class="accent">Healthcare</span><br>
                At Your Fingertips.
            </h1>
            <p class="hero-sub">
                Connect with world-class specialists, book appointments in seconds, and manage your entire health journey — all from one intelligent platform.
            </p>
            <div class="hero-btns">
                <a href="{{ route('register') }}" class="btn-hero-primary">
                    Book an Appointment
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
                <a href="#doctors" class="btn-hero-secondary">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    See Our Team
                </a>
            </div>
            <div class="hero-trust">
                <div class="trust-item">
                    <svg width="16" height="16" fill="none" stroke="#22c55e" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    Licensed & Certified
                </div>
                <div class="trust-divider"></div>
                <div class="trust-item">
                    <svg width="16" height="16" fill="none" stroke="#60a5fa" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    100% Secure
                </div>
                <div class="trust-divider"></div>
                <div class="trust-item">
                    <svg width="16" height="16" fill="none" stroke="#a78bfa" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    24/7 Booking
                </div>
            </div>
        </div>

        {{-- Right Visual --}}
        <div class="hero-visual" style="animation:slideRight .9s ease .2s both">
            <div class="hero-img-wrap">
                <div style="width:100%;height:460px;background:linear-gradient(135deg,#0d1b4b 0%,#1e1b4b 40%,#0f172a 100%);display:flex;align-items:center;justify-content:center;position:relative;overflow:hidden">

                    {{-- Glowing circles --}}
                    <div style="position:absolute;width:300px;height:300px;border-radius:50%;background:radial-gradient(circle,rgba(37,99,235,0.25),transparent 70%);top:-50px;right:-50px"></div>
                    <div style="position:absolute;width:200px;height:200px;border-radius:50%;background:radial-gradient(circle,rgba(124,58,237,0.2),transparent 70%);bottom:20px;left:20px"></div>

                    {{-- Medical SVG Illustration --}}
                    <svg viewBox="0 0 400 380" width="340" height="340" fill="none" xmlns="http://www.w3.org/2000/svg" style="position:relative;z-index:1">
                        {{-- Hospital building --}}
                        <rect x="80" y="140" width="240" height="210" rx="8" fill="rgba(255,255,255,0.06)" stroke="rgba(255,255,255,0.12)" stroke-width="1.5"/>
                        <rect x="100" y="160" width="200" height="170" rx="6" fill="rgba(255,255,255,0.04)"/>

                        {{-- Cross symbol on building --}}
                        <rect x="185" y="155" width="30" height="10" rx="3" fill="#3b82f6" opacity=".8"/>
                        <rect x="195" y="145" width="10" height="30" rx="3" fill="#3b82f6" opacity=".8"/>

                        {{-- Windows --}}
                        <rect x="110" y="185" width="40" height="35" rx="4" fill="rgba(59,130,246,0.2)" stroke="rgba(59,130,246,0.3)" stroke-width="1"/>
                        <rect x="165" y="185" width="40" height="35" rx="4" fill="rgba(59,130,246,0.2)" stroke="rgba(59,130,246,0.3)" stroke-width="1"/>
                        <rect x="250" y="185" width="40" height="35" rx="4" fill="rgba(59,130,246,0.2)" stroke="rgba(59,130,246,0.3)" stroke-width="1"/>
                        <rect x="110" y="235" width="40" height="35" rx="4" fill="rgba(124,58,237,0.2)" stroke="rgba(124,58,237,0.3)" stroke-width="1"/>
                        <rect x="250" y="235" width="40" height="35" rx="4" fill="rgba(124,58,237,0.2)" stroke="rgba(124,58,237,0.3)" stroke-width="1"/>

                        {{-- Door --}}
                        <rect x="175" y="290" width="50" height="60" rx="4" fill="rgba(255,255,255,0.08)" stroke="rgba(255,255,255,0.15)" stroke-width="1.5"/>
                        <circle cx="218" cy="322" r="3" fill="rgba(255,255,255,0.4)"/>

                        {{-- Doctor figure --}}
                        <circle cx="290" cy="110" r="22" fill="rgba(59,130,246,0.15)" stroke="rgba(59,130,246,0.4)" stroke-width="1.5"/>
                        <circle cx="290" cy="100" r="12" fill="rgba(255,255,255,0.12)" stroke="rgba(255,255,255,0.2)" stroke-width="1.5"/>
                        <path d="M268 140 Q290 148 312 140" stroke="rgba(255,255,255,0.2)" stroke-width="1.5" fill="none"/>

                        {{-- Stethoscope --}}
                        <path d="M305 118 Q320 108 325 120 Q330 132 315 135" stroke="#10b981" stroke-width="2" fill="none" stroke-linecap="round"/>
                        <circle cx="315" cy="137" r="4" fill="#10b981" opacity=".7"/>

                        {{-- Patient figure --}}
                        <circle cx="110" cy="110" r="22" fill="rgba(124,58,237,0.15)" stroke="rgba(124,58,237,0.4)" stroke-width="1.5"/>
                        <circle cx="110" cy="100" r="12" fill="rgba(255,255,255,0.1)" stroke="rgba(255,255,255,0.15)" stroke-width="1.5"/>
                        <path d="M88 140 Q110 148 132 140" stroke="rgba(255,255,255,0.15)" stroke-width="1.5" fill="none"/>

                        {{-- Medical chart / clipboard --}}
                        <rect x="155" y="50" width="90" height="70" rx="6" fill="rgba(255,255,255,0.07)" stroke="rgba(255,255,255,0.15)" stroke-width="1.5"/>
                        <line x1="168" y1="70" x2="232" y2="70" stroke="rgba(255,255,255,0.3)" stroke-width="1.5" stroke-linecap="round"/>
                        <line x1="168" y1="82" x2="232" y2="82" stroke="rgba(255,255,255,0.2)" stroke-width="1.5" stroke-linecap="round"/>
                        <line x1="168" y1="94" x2="215" y2="94" stroke="rgba(255,255,255,0.2)" stroke-width="1.5" stroke-linecap="round"/>
                        {{-- Pulse line on chart --}}
                        <polyline points="168,108 180,108 185,95 192,118 198,98 205,108 232,108" stroke="#3b82f6" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"/>

                        {{-- Floating pills/elements --}}
                        <circle cx="55" cy="200" r="8" fill="rgba(16,185,129,0.3)" stroke="rgba(16,185,129,0.5)" stroke-width="1.5"/>
                        <circle cx="345" cy="250" r="6" fill="rgba(251,191,36,0.3)" stroke="rgba(251,191,36,0.5)" stroke-width="1.5"/>
                        <circle cx="60" cy="300" r="5" fill="rgba(124,58,237,0.3)" stroke="rgba(124,58,237,0.5)" stroke-width="1.5"/>

                        {{-- Ground --}}
                        <line x1="60" y1="350" x2="340" y2="350" stroke="rgba(255,255,255,0.08)" stroke-width="1.5"/>
                        {{-- Trees/plants --}}
                        <rect x="65" y="330" width="8" height="20" rx="2" fill="rgba(16,185,129,0.3)"/>
                        <ellipse cx="69" cy="325" rx="12" ry="10" fill="rgba(16,185,129,0.2)" stroke="rgba(16,185,129,0.4)" stroke-width="1"/>
                        <rect x="320" y="330" width="8" height="20" rx="2" fill="rgba(16,185,129,0.3)"/>
                        <ellipse cx="324" cy="325" rx="12" ry="10" fill="rgba(16,185,129,0.2)" stroke="rgba(16,185,129,0.4)" stroke-width="1"/>
                    </svg>
                </div>
            </div>
            {{-- Float Card 1 --}}
            <div class="hero-float-card card-1">
                <div class="float-icon" style="background:#dcfce7">
                    <svg width="20" height="20" fill="none" stroke="#16a34a" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div class="float-text">
                    <p>Appointment Confirmed</p>
                    <strong>Dr. Sarah Johnson</strong>
                </div>
            </div>
            {{-- Float Card 2 --}}
            <div class="hero-float-card card-2">
                <div class="float-icon" style="background:#ede9fe">
                    <svg width="20" height="20" fill="none" stroke="#7c3aed" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <div class="float-text">
                    <p>Active Patients Today</p>
                    <strong>{{ $doctors->count() * 4 }}+ Patients</strong>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ════════════════ STATS ════════════════ --}}
<div class="stats-strip reveal">
    <div class="stats-grid">
        @foreach([
            ['num'=> $doctors->count(), 'suffix'=>'+', 'label'=>'Specialist Doctors', 'icon'=>'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z'],
            ['num'=> $services->count(), 'suffix'=>'+', 'label'=>'Medical Services', 'icon'=>'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2'],
            ['num'=> 5000, 'suffix'=>'+', 'label'=>'Patients Served', 'icon'=>'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
            ['num'=> 98, 'suffix'=>'%', 'label'=>'Patient Satisfaction', 'icon'=>'M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z'],
        ] as $s)
        <div class="stat-item">
            <span class="stat-num counter" data-target="{{ $s['num'] }}" data-suffix="{{ $s['suffix'] }}">0</span>
            <p class="stat-label">{{ $s['label'] }}</p>
        </div>
        @endforeach
    </div>
</div>

{{-- ════════════════ SERVICES ════════════════ --}}
@if($services->count())
<section id="services" style="padding:100px 2rem;background:#f8faff">
    <div style="max-width:1200px;margin:0 auto">
        <div class="sec-header reveal">
            <div class="sec-badge">✦ Our Services</div>
            <h2 class="sec-title">Comprehensive Medical Care</h2>
            <p class="sec-sub">From routine checkups to complex procedures — we cover every aspect of your health</p>
        </div>
        @php
            $sColors=[['#3b82f6','#dbeafe'],['#7c3aed','#ede9fe'],['#059669','#d1fae5'],['#d97706','#fef3c7'],['#dc2626','#fee2e2'],['#0891b2','#cffafe']];
            $sIcons=['M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z','M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2','M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z','M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z','M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-1a2 2 0 100 4h1a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-1a2 2 0 10-4 0v1a1 1 0 01-1 1H7a1 1 0 01-1-1v-3a1 1 0 00-1-1H4a2 2 0 110-4h1a1 1 0 001-1V7a1 1 0 011-1h3a1 1 0 001-1V4z','M9 3H5a2 2 0 00-2 2v4m6-6h10a2 2 0 012 2v4M9 3v18m0 0h10a2 2 0 002-2V9M9 21H5a2 2 0 01-2-2V9m0 0h18'];
        @endphp
        <div class="services-grid">
            @foreach($services as $i => $svc)
            @php [$fc,$bc] = $sColors[$i % count($sColors)]; $ic = $sIcons[$i % count($sIcons)]; @endphp
            <div class="svc-card reveal" style="transition-delay:{{ ($i % 3) * 0.1 }}s">
                <div class="svc-icon" style="background:{{ $bc }}">
                    <svg width="26" height="26" fill="none" stroke="{{ $fc }}" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $ic }}"/></svg>
                </div>
                <div style="font-size:.7rem;font-weight:700;color:{{ $fc }};letter-spacing:.08em;text-transform:uppercase;margin-bottom:8px">{{ $svc->department }}</div>
                <h3>{{ $svc->name }}</h3>
                <p>{{ $svc->description ?: 'Professional care by experienced specialists dedicated to your wellbeing.' }}</p>
                <div class="svc-footer">
                    <div class="svc-price">JD {{ number_format($svc->price,0) }} <span>/ session</span></div>
                    <a href="{{ route('register') }}" style="background:{{ $fc }};color:#fff;padding:9px 18px;border-radius:10px;font-size:.8rem;font-weight:700;text-decoration:none;transition:all .2s;display:inline-flex;align-items:center;gap:6px" onmouseover="this.style.opacity='.8'" onmouseout="this.style.opacity='1'">
                        Book →
                    </a>
                </div>
            </div>
            @endforeach
        </div>
        <div style="text-align:center;margin-top:48px" class="reveal">
            <a href="{{ route('services') }}" style="display:inline-flex;align-items:center;gap:8px;color:#2563eb;font-weight:700;font-size:.95rem;text-decoration:none;border-bottom:2px solid transparent;transition:border-color .2s" onmouseover="this.style.borderBottomColor='#2563eb'" onmouseout="this.style.borderBottomColor='transparent'">
                Explore All Services →
            </a>
        </div>
    </div>
</section>
@endif

{{-- ════════════════ FEATURES ════════════════ --}}
<section id="features" style="padding:100px 2rem;background:#fff">
    <div style="max-width:1200px;margin:0 auto">

        <div class="feature-row">
            <div class="reveal-left">
                <div style="width:100%;height:380px;border-radius:24px;box-shadow:0 20px 60px rgba(0,0,0,.12);background:linear-gradient(135deg,#eff6ff,#f5f3ff);display:flex;align-items:center;justify-content:center;position:relative;overflow:hidden">
                    <div style="position:absolute;top:-40px;right:-40px;width:200px;height:200px;border-radius:50%;background:radial-gradient(circle,rgba(37,99,235,0.12),transparent 70%)"></div>
                    <svg viewBox="0 0 320 280" width="280" height="280" fill="none" xmlns="http://www.w3.org/2000/svg">
                        {{-- Doctor desk scene --}}
                        <rect x="50" y="160" width="220" height="10" rx="4" fill="#dbeafe"/>
                        <rect x="70" y="80" width="160" height="90" rx="10" fill="white" stroke="#bfdbfe" stroke-width="2"/>
                        {{-- Monitor --}}
                        <rect x="80" y="88" width="140" height="74" rx="6" fill="#eff6ff"/>
                        {{-- Screen content --}}
                        <rect x="90" y="96" width="80" height="6" rx="3" fill="#3b82f6" opacity=".5"/>
                        <rect x="90" y="108" width="120" height="4" rx="2" fill="#94a3b8" opacity=".5"/>
                        <rect x="90" y="118" width="100" height="4" rx="2" fill="#94a3b8" opacity=".3"/>
                        <polyline points="90,145 104,145 110,130 120,155 130,135 140,145 180,145" stroke="#3b82f6" stroke-width="2" fill="none" stroke-linecap="round"/>
                        {{-- Doctor --}}
                        <circle cx="240" cy="130" r="28" fill="#dbeafe" stroke="#93c5fd" stroke-width="2"/>
                        <circle cx="240" cy="118" r="14" fill="white" stroke="#bfdbfe" stroke-width="1.5"/>
                        <path d="M220 155 Q240 162 260 155" stroke="#bfdbfe" stroke-width="1.5" fill="none"/>
                        {{-- Stethoscope --}}
                        <path d="M252 126 Q264 116 268 126 Q272 136 260 140" stroke="#2563eb" stroke-width="2" fill="none" stroke-linecap="round"/>
                        <circle cx="260" cy="142" r="4" fill="#2563eb" opacity=".6"/>
                        {{-- Pills --}}
                        <rect x="55" y="175" width="30" height="16" rx="8" fill="#c7d2fe" stroke="#818cf8" stroke-width="1"/>
                        <line x1="70" y1="175" x2="70" y2="191" stroke="#818cf8" stroke-width="1"/>
                        <rect x="95" y="178" width="24" height="12" rx="6" fill="#bbf7d0" stroke="#6ee7b7" stroke-width="1"/>
                        <line x1="107" y1="178" x2="107" y2="190" stroke="#6ee7b7" stroke-width="1"/>
                        {{-- Calendar --}}
                        <rect x="50" y="200" width="70" height="55" rx="8" fill="white" stroke="#bfdbfe" stroke-width="1.5"/>
                        <rect x="50" y="200" width="70" height="16" rx="8" fill="#dbeafe"/>
                        <rect x="57" y="220" width="8" height="8" rx="2" fill="#93c5fd"/>
                        <rect x="71" y="220" width="8" height="8" rx="2" fill="#93c5fd"/>
                        <rect x="85" y="220" width="8" height="8" rx="2" fill="#3b82f6"/>
                        <rect x="57" y="234" width="8" height="8" rx="2" fill="#93c5fd"/>
                        <rect x="71" y="234" width="8" height="8" rx="2" fill="#3b82f6"/>
                    </svg>
                </div>
            </div>
            <div class="reveal-right">
                <span class="feature-label">Why Choose Us</span>
                <h2 class="feature-title">NovaCare Built for the Modern Patient</h2>
                <p class="feature-text">We've reimagined what a clinic visit should feel like — seamless, stress-free, and centered entirely around you.</p>
                <ul class="feature-list">
                    @foreach(['Online booking in under 2 minutes','Digital medical records, always accessible','Direct communication with your doctor','Automatic appointment reminders'] as $item)
                    <li>
                        <div class="feature-check">
                            <svg width="14" height="14" fill="none" stroke="#2563eb" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        {{ $item }}
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <div class="feature-row reverse">
            <div class="reveal-left">
                <span class="feature-label">Advanced Technology</span>
                <h2 class="feature-title">Powered by Intelligent Healthcare</h2>
                <p class="feature-text">Our platform uses the latest technology to ensure your experience is smooth from the first visit to follow-up care.</p>
                <ul class="feature-list">
                    @foreach(['Smart appointment scheduling system','Secure encrypted patient records','Real-time notifications & updates','Multi-specialist referral system'] as $item)
                    <li>
                        <div class="feature-check">
                            <svg width="14" height="14" fill="none" stroke="#7c3aed" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        {{ $item }}
                    </li>
                    @endforeach
                </ul>
            </div>
            <div class="reveal-right">
                <div style="width:100%;height:380px;border-radius:24px;box-shadow:0 20px 60px rgba(0,0,0,.12);background:linear-gradient(135deg,#f5f3ff,#fdf4ff);display:flex;align-items:center;justify-content:center;position:relative;overflow:hidden">
                    <div style="position:absolute;bottom:-40px;left:-40px;width:200px;height:200px;border-radius:50%;background:radial-gradient(circle,rgba(124,58,237,0.12),transparent 70%)"></div>
                    <svg viewBox="0 0 320 280" width="280" height="280" fill="none" xmlns="http://www.w3.org/2000/svg">
                        {{-- Team of 3 doctors --}}
                        {{-- Doctor 1 (center) --}}
                        <circle cx="160" cy="100" r="35" fill="#ede9fe" stroke="#c4b5fd" stroke-width="2"/>
                        <circle cx="160" cy="86" r="18" fill="white" stroke="#ddd6fe" stroke-width="1.5"/>
                        <path d="M134 128 Q160 138 186 128" stroke="#ddd6fe" stroke-width="2" fill="none"/>
                        {{-- Lab coat --}}
                        <rect x="140" y="128" width="40" height="50" rx="6" fill="white" stroke="#e2e8f0" stroke-width="1.5"/>
                        <rect x="153" y="135" width="14" height="5" rx="2" fill="#7c3aed" opacity=".5"/>
                        {{-- Doctor 2 (left) --}}
                        <circle cx="75" cy="115" r="28" fill="#dbeafe" stroke="#93c5fd" stroke-width="1.5"/>
                        <circle cx="75" cy="103" r="14" fill="white" stroke="#bfdbfe" stroke-width="1"/>
                        <path d="M54 136 Q75 144 96 136" stroke="#bfdbfe" stroke-width="1.5" fill="none"/>
                        <rect x="60" y="136" width="30" height="40" rx="5" fill="white" stroke="#e2e8f0" stroke-width="1"/>
                        {{-- Doctor 3 (right) --}}
                        <circle cx="245" cy="115" r="28" fill="#d1fae5" stroke="#6ee7b7" stroke-width="1.5"/>
                        <circle cx="245" cy="103" r="14" fill="white" stroke="#a7f3d0" stroke-width="1"/>
                        <path d="M224 136 Q245 144 266 136" stroke="#a7f3d0" stroke-width="1.5" fill="none"/>
                        <rect x="230" y="136" width="30" height="40" rx="5" fill="white" stroke="#e2e8f0" stroke-width="1"/>
                        {{-- Connecting line --}}
                        <path d="M96 170 Q130 185 160 178 Q190 185 224 170" stroke="#e2e8f0" stroke-width="1.5" stroke-dasharray="4,3" fill="none"/>
                        {{-- Central medical cross --}}
                        <circle cx="160" cy="220" r="20" fill="white" stroke="#ede9fe" stroke-width="2" style="filter:drop-shadow(0 4px 8px rgba(0,0,0,.08))"/>
                        <rect x="154" y="213" width="12" height="14" rx="2" fill="#7c3aed" opacity=".7"/>
                        <rect x="150" y="217" width="20" height="6" rx="2" fill="#7c3aed" opacity=".7"/>
                        {{-- Small icons around --}}
                        <circle cx="55" cy="200" r="12" fill="white" stroke="#fde68a" stroke-width="1.5"/>
                        <text x="51" y="205" font-size="10">⚕️</text>
                        <circle cx="265" cy="200" r="12" fill="white" stroke="#a7f3d0" stroke-width="1.5"/>
                        <text x="261" y="205" font-size="10">💊</text>
                        <circle cx="160" cy="40" r="12" fill="white" stroke="#c4b5fd" stroke-width="1.5"/>
                        <text x="156" y="45" font-size="10">🏥</text>
                    </svg>
                </div>
            </div>
        </div>

    </div>
</section>

{{-- ════════════════ DOCTORS ════════════════ --}}
@if($doctors->count())
<section id="doctors" style="padding:100px 2rem;background:#f8faff">
    <div style="max-width:1200px;margin:0 auto">
        <div class="sec-header reveal">
            <div class="sec-badge">✦ Medical Team</div>
            <h2 class="sec-title">Meet Our Specialists</h2>
            <p class="sec-sub">Board-certified physicians with years of experience dedicated to your health</p>
        </div>
        @php
            $dCovBg = ['linear-gradient(135deg,#dbeafe,#eff6ff)','linear-gradient(135deg,#ede9fe,#f5f3ff)','linear-gradient(135deg,#d1fae5,#ecfdf5)','linear-gradient(135deg,#fef3c7,#fffbeb)','linear-gradient(135deg,#fce7f3,#fdf2f8)','linear-gradient(135deg,#cffafe,#ecfeff)'];
            $dAvatarBg = [['#dbeafe','#1d4ed8'],['#ede9fe','#5b21b6'],['#d1fae5','#065f46'],['#fef3c7','#92400e'],['#fce7f3','#9d174d'],['#cffafe','#155e75']];
            $dBtnBg = ['#2563eb','#7c3aed','#059669','#d97706','#db2777','#0891b2'];
        @endphp
        <div class="doctors-grid">
            @foreach($doctors as $i => $doc)
            @php [$ab,$at]=$dAvatarBg[$i%count($dAvatarBg)]; $cb=$dCovBg[$i%count($dCovBg)]; $bb=$dBtnBg[$i%count($dBtnBg)]; @endphp
            <div class="doc-card reveal" style="transition-delay:{{ ($i%3)*.1 }}s">
                <div class="doc-cover" style="background:{{ $cb }}">
                    <div class="doc-avatar" style="background:{{ $ab }};color:{{ $at }}">
                        @if($doc->avatar_url)
                            <img src="{{ $doc->avatar_url }}" style="width:100%;height:100%;object-fit:cover;border-radius:50%">
                        @else
                            {{ strtoupper(substr($doc->name,0,2)) }}
                        @endif
                    </div>
                </div>
                <div class="doc-body">
                    <h3 class="doc-name">{{ $doc->name }}</h3>
                    <p class="doc-spec" style="color:{{ $at }}">{{ $doc->doctorProfile?->specialty }}</p>
                    @if($doc->doctorProfile?->experience_years)
                    <p class="doc-exp">{{ $doc->doctorProfile->experience_years }} yrs experience</p>
                    @endif
                    <div class="doc-stars">
                        @for($s=0;$s<5;$s++)
                        <svg width="14" height="14" fill="#fbbf24" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        @endfor
                    </div>
                    @if($doc->doctorProfile?->consultation_fee)
                    <p class="doc-fee">Consultation: <strong style="color:#0f172a">JD {{ number_format($doc->doctorProfile->consultation_fee,0) }}</strong></p>
                    @endif
                    <a href="{{ route('register') }}" class="doc-btn" style="background:{{ $bb }}">Book Appointment</a>
                </div>
            </div>
            @endforeach
        </div>
        <div style="text-align:center;margin-top:48px" class="reveal">
            <a href="{{ route('doctors') }}" style="display:inline-flex;align-items:center;gap:8px;color:#2563eb;font-weight:700;font-size:.95rem;text-decoration:none">
                View All Specialists →
            </a>
        </div>
    </div>
</section>
@endif

{{-- ════════════════ HOW IT WORKS ════════════════ --}}
<section style="padding:100px 2rem;background:#fff" id="process">
    <div style="max-width:1000px;margin:0 auto">
        <div class="sec-header reveal">
            <div class="sec-badge">✦ Simple Process</div>
            <h2 class="sec-title">Get Care in 3 Easy Steps</h2>
            <p class="sec-sub">From registration to recovery — we make it effortless</p>
        </div>
        <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:48px;position:relative">
            <div style="position:absolute;top:48px;left:20%;right:20%;height:2px;background:linear-gradient(90deg,#3b82f6,#7c3aed,#10b981)"></div>
            @foreach([
                ['01','Create Account','Register in 60 seconds. No paperwork.','#3b82f6','M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z'],
                ['02','Book Specialist','Choose your doctor & preferred time.','#7c3aed','M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],
                ['03','Get Treated','Visit, receive care, and follow up.','#10b981','M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
            ] as $idx => $step)
            <div class="reveal" style="text-align:center;transition-delay:{{ $idx*.15 }}s">
                <div style="width:96px;height:96px;border-radius:24px;background:{{ $step[3] }}15;border:2px solid {{ $step[3] }}30;display:flex;align-items:center;justify-content:center;margin:0 auto 24px;position:relative;z-index:1">
                    <svg width="40" height="40" fill="none" stroke="{{ $step[3] }}" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $step[4] }}"/></svg>
                </div>
                <div style="font-size:.7rem;font-weight:800;color:{{ $step[3] }};letter-spacing:.12em;margin-bottom:10px">STEP {{ $step[0] }}</div>
                <h3 style="font-size:1.15rem;font-weight:800;color:#0f172a;margin-bottom:10px">{{ $step[1] }}</h3>
                <p style="font-size:.875rem;color:#64748b;line-height:1.65">{{ $step[2] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ════════════════ CTA ════════════════ --}}
<section class="cta-section">
    <div class="cta-content reveal">
        <div style="display:inline-flex;align-items:center;gap:8px;padding:8px 18px;background:rgba(255,255,255,0.1);border:1px solid rgba(255,255,255,0.2);border-radius:999px;color:rgba(255,255,255,.8);font-size:.75rem;font-weight:600;text-transform:uppercase;letter-spacing:.08em;margin-bottom:28px">
            <span style="width:7px;height:7px;background:#22c55e;border-radius:50%;animation:pulse 2s infinite;display:inline-block"></span>
            Start Your Journey Today
        </div>
        <h2 style="font-size:clamp(2rem,4vw,3.2rem);font-weight:900;color:#fff;line-height:1.15;margin-bottom:18px;letter-spacing:-.02em">
            Take Control of<br>Your Health Today.
        </h2>
        <p style="color:rgba(255,255,255,.65);font-size:1.1rem;line-height:1.7;margin-bottom:40px">
            Join thousands of patients who have already discovered a better way to manage their healthcare.
        </p>
        <div style="display:flex;gap:16px;justify-content:center;flex-wrap:wrap">
            <a href="{{ route('register') }}" style="padding:16px 36px;background:linear-gradient(135deg,#2563eb,#7c3aed);border-radius:14px;color:#fff;text-decoration:none;font-weight:800;font-size:1rem;box-shadow:0 8px 30px rgba(37,99,235,.5);transition:all .3s;display:inline-flex;align-items:center;gap:8px" onmouseover="this.style.transform='translateY(-3px)'" onmouseout="this.style.transform='translateY(0)'">
                Register for Free
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
            <a href="{{ route('login') }}" style="padding:16px 36px;border:2px solid rgba(255,255,255,.3);border-radius:14px;color:#fff;text-decoration:none;font-weight:700;font-size:1rem;transition:all .3s" onmouseover="this.style.background='rgba(255,255,255,.1)'" onmouseout="this.style.background='transparent'">
                Login
            </a>
        </div>
    </div>
</section>

{{-- ════════════════ FOOTER ════════════════ --}}
<footer class="footer">
    <div class="footer-grid">
        <div class="footer-brand">
            <div style="margin-bottom:4px">
                <img src="{{ asset('images/novacare-logo-white.svg') }}" alt="NovaCare" style="height:50px">
            </div>
            <p class="footer-brand p">Advanced healthcare management connecting patients with world-class medical specialists across Jordan.</p>
        </div>
        <div class="footer-col">
            <h4>Services</h4>
            <a href="{{ route('services') }}">All Services</a>
            <a href="{{ route('doctors') }}">Our Doctors</a>
            <a href="{{ route('register') }}">Book Now</a>
        </div>
        <div class="footer-col">
            <h4>Account</h4>
            <a href="{{ route('register') }}">Register</a>
            <a href="{{ route('login') }}">Login</a>
        </div>
        <div class="footer-col" id="contact-info">
            <h4>Contact</h4>
            <a href="#">📍 Amman, Jordan</a>
            <a href="#">📞 +962 79 841 0992</a>
            <a href="#">✉️ info@novacare.jo</a>
            <a href="#">🕐 Sun–Thu 8AM–8PM</a>
        </div>
    </div>
    <div class="footer-bottom">
        <p>© {{ date('Y') }} NovaCare Healthcare. All rights reserved.</p>
        <p style="color:#334155">Built with ❤️ in Jordan</p>
    </div>
</footer>

{{-- ════════════════ JAVASCRIPT ════════════════ --}}
<script>
// ── Navbar scroll effect ──
const nav = document.getElementById('navbar');
window.addEventListener('scroll', () => {
    nav.classList.toggle('solid', window.scrollY > 60);
});
nav.classList.add('solid');

// ── Scroll reveal ──
const observer = new IntersectionObserver((entries) => {
    entries.forEach(e => { if(e.isIntersecting) { e.target.classList.add('visible'); } });
}, { threshold: 0.12 });
document.querySelectorAll('.reveal,.reveal-left,.reveal-right').forEach(el => observer.observe(el));

// ── Counter animation ──
const counters = document.querySelectorAll('.counter');
const countObserver = new IntersectionObserver((entries) => {
    entries.forEach(e => {
        if (!e.isIntersecting) return;
        const el = e.target;
        const target = parseInt(el.dataset.target);
        const suffix = el.dataset.suffix || '';
        const duration = 1800;
        const step = target / (duration / 16);
        let current = 0;
        const timer = setInterval(() => {
            current = Math.min(current + step, target);
            el.textContent = (current >= 1000 ? (current/1000).toFixed(1)+'K' : Math.floor(current)) + suffix;
            if (current >= target) { el.textContent = (target >= 1000 ? (target/1000).toFixed(1)+'K' : target) + suffix; clearInterval(timer); }
        }, 16);
        countObserver.unobserve(el);
    });
}, { threshold: 0.5 });
counters.forEach(c => countObserver.observe(c));

// ── Particle generator ──
(function() {
    const container = document.getElementById('particles');
    const colors = ['rgba(96,165,250,','rgba(167,139,250,','rgba(52,211,153,','rgba(251,191,36,'];
    for (let i = 0; i < 55; i++) {
        const p = document.createElement('div');
        p.className = 'particle';
        const size = Math.random() * 5 + 2;
        const color = colors[Math.floor(Math.random() * colors.length)] + (Math.random() * 0.5 + 0.1) + ')';
        const x = Math.random() * 100, y = Math.random() * 100;
        const dur = Math.random() * 8 + 5;
        const delay = Math.random() * 6;
        p.style.cssText = `width:${size}px;height:${size}px;left:${x}%;top:${y}%;background:${color};animation-duration:${dur}s;animation-delay:${delay}s`;
        container.appendChild(p);
    }
})();

// ── Smooth scroll ──
document.querySelectorAll('a[href^="#"]').forEach(a => {
    a.addEventListener('click', e => {
        const target = document.querySelector(a.getAttribute('href'));
        if (target) { e.preventDefault(); target.scrollIntoView({ behavior: 'smooth', block: 'start' }); }
    });
});
</script>
@endsection
