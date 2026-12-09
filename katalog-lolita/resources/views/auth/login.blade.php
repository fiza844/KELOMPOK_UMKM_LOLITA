<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Pengelola — Butik Lolita Ende</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: { cream: '#FBF8F3', sand: '#F3ECE1', wine: '#6B1D24', 'wine-dark': '#471015', gold: '#B88A3E', ink: '#231F20' },
                    fontFamily: { serif: ['"Cormorant Garamond"', 'serif'], sans: ['"DM Sans"', 'sans-serif'] }
                }
            }
        }
    </script>
</head>
<body class="bg-cream text-ink font-sans antialiased flex items-center justify-center min-h-screen">
    <div class="max-w-md w-full bg-white rounded-3xl p-8 shadow-xl border border-wine/10 mx-4">
        
        <div class="text-center mb-6">
            <span class="font-serif text-3xl font-bold text-wine tracking-widest block mb-1">LOLITA</span>
            <span class="text-xs text-gold font-medium uppercase tracking-wider">Login Pengelola Butik</span>
        </div>

        <!-- Notifikasi Error Umum -->
        @if ($errors->any() && !session('lockout_time'))
            <div class="mb-5 p-3.5 bg-red-50 border border-red-200 text-red-600 text-xs rounded-xl">
                <ul class="list-disc pl-4 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Kotak Blokir & Hitung Mundur 15 Menit -->
        <div id="lockout-banner" class="{{ session('lockout_time') ? '' : 'hidden' }} mb-6 p-4 bg-red-50 border border-red-300 text-red-700 rounded-2xl text-center">
            <p class="font-bold text-sm mb-1">⚠️ Akun Diblokir Sementara</p>
            <p class="text-xs mb-3">Anda telah salah verifikasi CAPTCHA 3 kali. Halaman dikunci untuk keamanan.</p>
            <div class="inline-block bg-white px-4 py-2 rounded-xl border border-red-200 font-mono text-base font-bold text-red-600 shadow-inner">
                Waktu Tersisa: <span id="countdown-timer">15:00</span>
            </div>
        </div>

        <form id="login-form" action="{{ route('login.submit') }}" method="POST" class="space-y-4 text-xs font-medium {{ session('lockout_time') ? 'opacity-40 pointer-events-none' : '' }}">
            @csrf

            <!-- Email Address -->
            <div>
                <label class="block font-bold text-ink mb-1">Email address</label>
                <input type="email" name="email" id="input-email" value="{{ old('email') }}" required autofocus placeholder="nama@email.com" class="w-full px-4 py-3 border border-sand rounded-xl bg-cream/30 focus:outline-none focus:border-wine transition-all" {{ session('lockout_time') ? 'disabled' : '' }}>
            </div>

            <!-- Password -->
            <div>
                <label class="block font-bold text-ink mb-1">Password</label>
                <input type="password" name="password" id="input-password" required placeholder="••••••••" class="w-full px-4 py-3 border border-sand rounded-xl bg-cream/30 focus:outline-none focus:border-wine transition-all" {{ session('lockout_time') ? 'disabled' : '' }}>
            </div>

            <!-- Kotak Gambar CAPTCHA Visual -->
            <div class="space-y-2 pt-1">
                <div class="bg-sand/60 border border-sand rounded-2xl p-4 text-center select-none relative overflow-hidden flex items-center justify-center h-20 shadow-inner">
                    <div class="absolute inset-0 opacity-20 bg-[radial-gradient(#6B1D24_1px,transparent_1px)] [background-size:12px_12px]"></div>
                    <span class="font-serif text-3xl font-extrabold tracking-widest text-wine italic skew-x-6 drop-shadow-md">
                        {{ $captchaText ?? 'JLBjnG' }}
                    </span>
                </div>

                <div>
                    <label class="block font-bold text-ink mb-1">Enter the code shown above</label>
                    <input type="text" name="captcha" id="input-captcha" required placeholder="Ketik kode di atas..." class="w-full px-4 py-3 border border-sand rounded-xl bg-cream/30 font-bold focus:outline-none focus:border-wine transition-all" {{ session('lockout_time') ? 'disabled' : '' }}>
                </div>
            </div>

            <!-- Forgot Password Link -->
            <div class="text-left pt-1">
                <a href="{{ route('password.request') }}" id="link-forgot" class="text-blue-600 hover:underline font-bold text-xs">
                    Forgot password?
                </a>
            </div>

            <!-- Tombol Continue -->
            <div class="pt-3">
                <button type="submit" id="btn-submit" class="w-full bg-wine hover:bg-wine-dark text-white font-bold py-3.5 rounded-xl transition-all shadow-md text-sm" {{ session('lockout_time') ? 'disabled' : '' }}>
                    Continue ➔
                </button>
            </div>

            <div class="text-center pt-2">
                <a href="{{ route('catalog.index') }}" class="text-ink/60 hover:text-wine font-bold">← Kembali ke Katalog Publik</a>
            </div>
        </form>
    </div>

    <!-- Skrip JavaScript Hitung Mundur Real-Time yang Aman & Akurat -->
    <script>
        let lockoutSeconds = {{ session('lockout_time', 0) > time() ? session('lockout_time') - time() : 0 }};

        // Proteksi agar jika data sesi sebelumnya rusak/terlalu tinggi, batasan otomatis kembali ke 15 menit (900 detik)
        if (lockoutSeconds > 900) {
            lockoutSeconds = 900;
        }

        if (lockoutSeconds > 0) {
            startCountdown(lockoutSeconds);
        }

        function startCountdown(duration) {
            let timer = duration;
            const banner = document.getElementById('lockout-banner');
            const form = document.getElementById('login-form');
            const display = document.getElementById('countdown-timer');
            const inputs = form.querySelectorAll('input, button, a');

            form.classList.add('opacity-40', 'pointer-events-none');
            inputs.forEach(el => el.setAttribute('disabled', 'true'));
            banner.classList.remove('hidden');

            const interval = setInterval(function () {
                let minutes = Math.floor(timer / 60);
                let seconds = timer % 60;

                minutes = minutes < 10 ? "0" + minutes : minutes;
                seconds = seconds < 10 ? "0" + seconds : seconds;

                display.textContent = minutes + ":" + seconds;

                if (--timer < 0) {
                    clearInterval(interval);
                    banner.classList.add('hidden');
                    form.classList.remove('opacity-40', 'pointer-events-none');
                    inputs.forEach(el => el.removeAttribute('disabled'));
                    window.location.reload();
                }
            }, 1000);
        }
    </script>
</body>
</html>