<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login · SABANA POS Management System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="login-page">
    <div class="login-bg-orb orb-1" aria-hidden="true"></div>
    <div class="login-bg-orb orb-2" aria-hidden="true"></div>
    <div class="login-bg-orb orb-3" aria-hidden="true"></div>

    <div class="login-wrap">
        <div class="login-art" id="loginArtStage">
            <div class="art-pattern" aria-hidden="true"></div>
            <div class="art-glow" aria-hidden="true"></div>

            <!-- Sabana Official Brand Header -->
            <div class="art-brand-top anim-stagger-1">
                <div class="sabana-hero-badge">
                    <span class="hero-badge-crest" aria-hidden="true">
                        <svg viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="32" cy="32" r="30" fill="#B91C1C" stroke="#FFE074" stroke-width="3"/>
                            <path d="M24 18C24 14.5 27 12 30 13.5C31.2 11 35 11 36.5 13.8C39.2 13 41.5 15.2 40.5 18.2L38 22H25.5L24 18Z" fill="#FFD44D"/>
                            <path d="M21 30C21 23.8 25.8 19 32 19C37.5 19 41.8 22.8 42.6 28.2L47 30.2L42.5 33.2C41.8 39.2 37.2 43.5 31.2 43.5C25.2 43.5 21 38.2 21 30Z" fill="#FFF8EC"/>
                            <circle cx="36.2" cy="27.2" r="2" fill="#A8131A"/>
                            <path d="M42.2 28.2L48.5 30.2L42.2 32.5V28.2Z" fill="#F8B427"/>
                            <path d="M22.5 32.5C25.5 31 29.5 32.2 31.2 35.2C28.8 37.8 25.2 38.2 22.5 36.5C21.6 35.2 21.6 33.6 22.5 32.5Z" fill="#F8B427"/>
                            <path d="M14 45.5H50L47.5 52.5C47 53.6 45.9 54.2 44.7 54.2H19.3C18.1 54.2 17 53.6 16.5 52.5L14 45.5Z" fill="#FFD44D"/>
                            <text x="32" y="51.8" text-anchor="middle" fill="#8D1117" font-family="Inter, Arial, sans-serif" font-size="6.8" font-weight="900" letter-spacing="0.8">SABANA</text>
                        </svg>
                    </span>
                    <div class="sabana-hero-wordmark">
                        <span class="brand-main">SABANA</span>
                        <span class="brand-ribbon">FRIED CHICKEN</span>
                    </div>
                </div>
                <div class="halal-chip">
                    <span class="halal-dot" aria-hidden="true"></span>
                    <span>Ayam Tepung Renyah &amp; Gurih</span>
                </div>
            </div>

            <!-- Crispy Fried Chicken Hero Showcase -->
            <div class="art-showcase anim-stagger-2">
                <div class="chicken-stage" id="chickenStage">
                    <div class="chicken-halo" aria-hidden="true"></div>
                    <div class="chicken-ring" aria-hidden="true"></div>

                    <!-- Rising Aroma Steam -->
                    <svg class="steam-waves" viewBox="0 0 180 70" fill="none" aria-hidden="true">
                        <path class="steam-path steam-1" d="M48 62C42 48 56 36 48 20C44 12 50 6 54 2" stroke="rgba(255,255,255,0.75)" stroke-width="3" stroke-linecap="round"/>
                        <path class="steam-path steam-2" d="M90 66C84 50 98 36 90 18C86 10 92 4 96 0" stroke="rgba(255,244,205,0.85)" stroke-width="3.5" stroke-linecap="round"/>
                        <path class="steam-path steam-3" d="M132 62C126 48 140 36 132 20C128 12 134 6 138 2" stroke="rgba(255,255,255,0.75)" stroke-width="3" stroke-linecap="round"/>
                    </svg>

                    <!-- Twinkling Crispy Sparkles -->
                    <span class="crispy-sparkle sp-1" aria-hidden="true">✦</span>
                    <span class="crispy-sparkle sp-2" aria-hidden="true">✦</span>
                    <span class="crispy-sparkle sp-3" aria-hidden="true">●</span>
                    <span class="crispy-sparkle sp-4" aria-hidden="true">✦</span>

                    <!-- 3 Signature Sabana Crispy Fried Chicken Pieces -->
                    <img
                        src="{{ asset('images/products/ayam-dada-nobg.png') }}"
                        alt="Ayam Dada Tepung Crispy Sabana"
                        class="chicken-hero-img back-piece"
                    >
                    <img
                        src="{{ asset('images/products/ayam-original-nobg.png') }}"
                        alt="Ayam Goreng Tepung Khas Sabana"
                        class="chicken-hero-img primary-piece"
                    >
                    <img
                        src="{{ asset('images/products/ayam-crispy-nobg.png') }}"
                        alt="Paha Ayam Crispy Sabana"
                        class="chicken-hero-img secondary-piece"
                    >

                    <!-- Signature Sabana Red & Gold Bucket -->
                    <div class="bucket-ribbon">
                        <div class="bucket-rim" aria-hidden="true"></div>
                        <div class="bucket-shine" aria-hidden="true"></div>
                        <div class="bucket-label">
                            <span class="bucket-title">SABANA</span>
                            <small class="bucket-sub">CRISPY ORIGINAL</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="art-tagline anim-stagger-3">
                <p class="tagline-script">Good Food, Good Business!</p>
                <span class="tagline-sub">Sistem kasir &amp; pembukuan internal gerai Sabana</span>
                <div class="hero-feature-pills">
                    <span>100% Halal</span>
                    <span>Fresh Setiap Hari</span>
                    <span>Kasir Cepat</span>
                </div>
            </div>
        </div>

        <div class="login-panel">
            <div class="login-panel-head anim-stagger-1">
                <div class="login-crest">
                    <div class="crest-pulse-ring" aria-hidden="true"></div>
                    @include('partials.sabana-logo', ['size' => 'lg', 'centered' => true, 'showSubtext' => false])
                </div>
                <h1>SABANA POS</h1>
                <p class="login-subtitle">Management System</p>
                <p class="muted">Masuk untuk mengelola kasir, stok, dan laporan gerai</p>
            </div>

            <form method="POST" action="{{ route('login.post') }}" id="loginForm" class="login-form anim-stagger-2">
                @csrf

                <div class="input-field-wrap">
                    <label for="usernameInput">Username atau Email</label>
                    <div class="input-icon-group">
                        <span class="input-ico" aria-hidden="true">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        </span>
                        <input
                            id="usernameInput"
                            name="username"
                            value="{{ old('username') }}"
                            placeholder="Username atau Email"
                            autocomplete="username"
                            required
                            autofocus
                        >
                    </div>
                </div>

                <div class="input-field-wrap">
                    <label for="passwordInput">Password</label>
                    <div class="input-icon-group">
                        <span class="input-ico" aria-hidden="true">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        </span>
                        <input
                            id="passwordInput"
                            type="password"
                            name="password"
                            placeholder="Password"
                            autocomplete="current-password"
                            required
                        >
                        <button type="button" class="toggle-pass" id="togglePassBtn" aria-label="Tampilkan password">
                            <svg id="eyeOpenIcon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                            <svg id="eyeClosedIcon" style="display:none" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
                        </button>
                    </div>
                </div>

                @if($errors->any())
                    <div class="login-error-pill" role="alert">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <button class="btn primary full login-submit-btn" type="submit" id="loginSubmitBtn">
                    <span class="btn-label">Masuk ke Sistem</span>
                    <span class="btn-arrow" aria-hidden="true">→</span>
                    <span class="btn-spinner" aria-hidden="true"></span>
                </button>
            </form>

            @unless(app()->isProduction())
            <div class="demo-box anim-stagger-3">
                <div class="demo-box-head">
                    <b>Akun Demo Operasional</b>
                    <span class="muted" id="demoHint">Klik untuk isi cepat</span>
                </div>
                <div class="demo-chips">
                    <button type="button" class="demo-chip" onclick="fillDemo('owner', 'password123', this)">
                        <strong>Owner</strong>
                        <span>owner / password123</span>
                    </button>
                    <button type="button" class="demo-chip" onclick="fillDemo('kasir', 'password123', this)">
                        <strong>Kasir</strong>
                        <span>kasir / password123</span>
                    </button>
                </div>
            </div>
            @endunless
        </div>
    </div>

    <script>
        const passInput = document.getElementById('passwordInput');
        const toggleBtn = document.getElementById('togglePassBtn');
        const eyeOpen = document.getElementById('eyeOpenIcon');
        const eyeClosed = document.getElementById('eyeClosedIcon');

        if (toggleBtn && passInput) {
            toggleBtn.addEventListener('click', function () {
                const isPassword = passInput.type === 'password';
                passInput.type = isPassword ? 'text' : 'password';
                eyeOpen.style.display = isPassword ? 'none' : 'block';
                eyeClosed.style.display = isPassword ? 'block' : 'none';
            });
        }

        const loginForm = document.getElementById('loginForm');
        const submitBtn = document.getElementById('loginSubmitBtn');
        if (loginForm && submitBtn) {
            loginForm.addEventListener('submit', function () {
                submitBtn.classList.add('is-loading');
                submitBtn.disabled = true;
                submitBtn.querySelector('.btn-label').textContent = 'Memproses...';
            });
        }

        function fillDemo(username, password, chipEl) {
            const userEl = document.getElementById('usernameInput');
            const passEl = document.getElementById('passwordInput');
            userEl.value = username;
            passEl.value = password;
            userEl.focus();

            document.querySelectorAll('.demo-chip').forEach(c => c.classList.remove('is-selected'));
            if (chipEl) {
                chipEl.classList.add('is-selected');
            }
            const hint = document.getElementById('demoHint');
            if (hint) {
                hint.textContent = 'Akun ' + username + ' terisi!';
            }
        }

        // Subtle 3D mouse parallax on the Sabana chicken showcase
        const artStage = document.getElementById('loginArtStage');
        const chickenStage = document.getElementById('chickenStage');
        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        if (artStage && chickenStage && !reduceMotion) {
            artStage.addEventListener('mousemove', function (e) {
                const rect = artStage.getBoundingClientRect();
                const x = ((e.clientX - rect.left) / rect.width - 0.5) * 14;
                const y = ((e.clientY - rect.top) / rect.height - 0.5) * 10;
                chickenStage.style.setProperty('--mx', x.toFixed(2) + 'px');
                chickenStage.style.setProperty('--my', y.toFixed(2) + 'px');
            });

            artStage.addEventListener('mouseleave', function () {
                chickenStage.style.setProperty('--mx', '0px');
                chickenStage.style.setProperty('--my', '0px');
            });
        }
    </script>
</body>
</html>
