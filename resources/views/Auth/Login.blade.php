<!DOCTYPE html>
<html lang="id" class="h-full">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link rel="icon" type="image/png" href="{{ asset('images/Logo.png') }}">
  <title>Masuk ke PawonTani - Sistem Informasi Kelompok Tani</title>

  @vite(['resources/css/app.css', 'resources/js/app.js'])

  <!-- Google Fonts: Plus Jakarta Sans -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
    rel="stylesheet">

  <!-- Lucide Icons -->
  <script src="https://unpkg.com/lucide@0.469.0/dist/umd/lucide.min.js" defer></script>

  <style>
    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
      background: linear-gradient(135deg, #FFFDF9 0%, #FBF9F4 50%, #FAF8F2 100%);
      min-height: 100vh;
    }
  </style>
</head>

<body class="min-h-screen flex flex-col justify-center items-center py-8 sm:py-12 px-4 relative overflow-x-hidden selection:bg-amber-100 selection:text-amber-900">

  <!-- Atmospheric Background Ambient Elements -->
  <div class="fixed top-[-100px] right-[-60px] w-[400px] h-[400px] rounded-full bg-amber-200/30 blur-3xl pointer-events-none -z-10"></div>
  <div class="fixed bottom-[-60px] left-[-60px] w-[320px] h-[320px] rounded-full bg-emerald-200/25 blur-3xl pointer-events-none -z-10"></div>

  <!-- Main Container -->
  <div class="w-full max-w-[440px] flex flex-col items-center">

    <!-- Top Return to Home Button -->
    <div class="w-full mb-3 px-1 flex items-center justify-between">
      <a href="{{ route('home') }}"
        class="text-xs font-bold text-slate-700 hover:text-pawon-800 transition-colors inline-flex items-center gap-1.5 group">
        <i data-lucide="arrow-left" class="w-3.5 h-3.5 transition-transform group-hover:-translate-x-0.5"></i>
        <span>Kembali ke Beranda</span>
      </a>
      <span class="text-[11px] font-semibold text-amber-900 bg-amber-50 px-2.5 py-0.5 rounded-full border border-amber-200/80">PawonTani v1.0</span>
    </div>

    <!-- Login Card -->
    <div class="w-full bg-white rounded-3xl border border-stone-200/90 shadow-xl shadow-stone-900/5 px-8 py-9 sm:px-10 sm:py-10 relative">

      <!-- Logo Section -->
      <div class="flex flex-col items-center text-center">
        <div class="relative group mb-3">
          <!-- Soft hover glow -->
          <div class="absolute -inset-1.5 rounded-full bg-gradient-to-tr from-emerald-500/15 to-amber-500/15 blur-md opacity-70 group-hover:opacity-100 transition-opacity"></div>
          
          <!-- Logo Image -->
          <img src="{{ asset('images/Logo.png') }}" alt="PawonTani Logo"
            class="relative w-20 h-20 sm:w-24 sm:h-24 object-contain drop-shadow-sm transition-transform duration-300 group-hover:scale-105">
        </div>

        <!-- Headline & Subtitle -->
        <h1 class="text-2xl font-black text-slate-900 tracking-tight">
          Masuk ke PawonTani
        </h1>
        <p class="text-xs sm:text-sm font-medium text-slate-500 mt-1">
          Sistem Informasi Kelompok Tani
        </p>
      </div>

      <!-- Optional Flash Notification Message -->
      @if(session('info'))
        <div class="mt-4 p-3 rounded-xl bg-amber-50 border border-amber-200 text-amber-950 text-xs flex items-center gap-2">
          <i data-lucide="info" class="w-4 h-4 text-amber-700 shrink-0"></i>
          <span>{{ session('info') }}</span>
        </div>
      @endif

      <!-- Error Messages -->
      @if($errors->any())
        <div class="mt-4 p-3 rounded-xl bg-red-50 border border-red-200 text-red-800 text-xs flex items-start gap-2">
          <i data-lucide="alert-circle" class="w-4 h-4 text-red-600 shrink-0 mt-0.5"></i>
          <div>
            @foreach($errors->all() as $error)
              <p>{{ $error }}</p>
            @endforeach
          </div>
        </div>
      @endif

      <!-- Form Section -->
      <form id="login-form" method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">
        @csrf

        <!-- Email / Username Input -->
        <div>
          <label for="login" class="block text-xs font-bold text-slate-800 mb-1.5">
            Email / Username <span class="text-red-600">*</span>
          </label>
          <input type="text" id="login" name="login" required autocomplete="username"
            placeholder="Masukkan email atau username"
            class="w-full h-[46px] px-3.5 rounded-xl border border-stone-200 bg-stone-50/50 text-slate-900 placeholder-slate-400 text-xs sm:text-sm focus:bg-white focus:border-pawon-700 focus:ring-3 focus:ring-pawon-700/15 transition-all">
        </div>

        <!-- Password Input -->
        <div>
          <label for="password" class="block text-xs font-bold text-slate-800 mb-1.5">
            Password <span class="text-red-600">*</span>
          </label>
          <div class="relative">
            <input type="password" id="password" name="password" required autocomplete="current-password"
              placeholder="Masukkan password"
              class="w-full h-[46px] px-3.5 pr-10 rounded-xl border border-stone-200 bg-stone-50/50 text-slate-900 placeholder-slate-400 text-xs sm:text-sm focus:bg-white focus:border-pawon-700 focus:ring-3 focus:ring-pawon-700/15 transition-all">
            
            <!-- Eye Toggle Button -->
            <button type="button" id="toggle-password"
              class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-pawon-700 focus:outline-none transition-colors p-1"
              aria-label="Tampilkan / Sembunyikan Password">
              <i data-lucide="eye" id="eye-icon" class="w-4 h-4"></i>
              <i data-lucide="eye-off" id="eye-off-icon" class="w-4 h-4 hidden"></i>
            </button>
          </div>
        </div>

        <!-- Options: Ingat saya & Lupa Password? -->
        <div class="flex items-center justify-between pt-0.5">
          <label class="flex items-center gap-2 cursor-pointer select-none">
            <input type="checkbox" name="remember" id="remember"
              class="w-4 h-4 rounded border-stone-300 text-pawon-700 accent-pawon-700 focus:ring-pawon-700/30 cursor-pointer">
            <span class="text-xs font-semibold text-slate-700">Ingat saya</span>
          </label>

          <a href="#" onclick="alert('Silakan hubungi Pengurus / Admin Kelompok Tani Anda untuk mereset kata sandi.'); return false;"
            class="text-xs font-bold text-amber-700 hover:text-amber-800 hover:underline transition-colors">
            Lupa Password?
          </a>
        </div>

        <!-- Submit Button: Masuk -->
        <div class="pt-2">
          <button type="submit" id="submit-btn"
            class="w-full h-[48px] rounded-xl bg-pawon-700 hover:bg-pawon-800 active:scale-[0.99] text-white font-extrabold text-sm shadow-md shadow-pawon-700/25 transition-all flex items-center justify-center gap-2 cursor-pointer">
            <span>Masuk</span>
          </button>
        </div>
      </form>

      <!-- Bottom Separator & Copyright Line -->
      <div class="mt-8 pt-5 border-t border-stone-100 text-center">
        <p class="text-[11px] text-slate-400 tracking-wide">
          &copy; 2026 PawonTani. Sistem Informasi Kelompok Tani.
        </p>
      </div>

    </div>

    <!-- Sub-footer Support Link -->
    <div class="mt-4 text-center">
      <p class="text-xs text-slate-500">
        Belum terdaftar?
        <a href="{{ route('home') }}#kontak" class="font-bold text-pawon-700 hover:text-pawon-800 hover:underline">
          Hubungi Pengurus Kelompok Tani
        </a>
      </p>
    </div>

  </div>

  <!-- Client-side script for Lucide Icons & Password Toggle -->
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      // Render Lucide Icons
      if (window.lucide) {
        window.lucide.createIcons();
      }

      // Password visibility toggle logic
      const toggleBtn = document.getElementById('toggle-password');
      const passwordInput = document.getElementById('password');
      const eyeIcon = document.getElementById('eye-icon');
      const eyeOffIcon = document.getElementById('eye-off-icon');

      if (toggleBtn && passwordInput) {
        toggleBtn.addEventListener('click', function(e) {
          e.preventDefault();
          const isPassword = passwordInput.getAttribute('type') === 'password';
          passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
          
          if (isPassword) {
            eyeIcon.classList.add('hidden');
            eyeOffIcon.classList.remove('hidden');
          } else {
            eyeIcon.classList.remove('hidden');
            eyeOffIcon.classList.add('hidden');
          }
        });
      }

      // Form submission feedback
      const loginForm = document.getElementById('login-form');
      const submitBtn = document.getElementById('submit-btn');

      if (loginForm && submitBtn) {
        loginForm.addEventListener('submit', function() {
          submitBtn.disabled = true;
          submitBtn.innerHTML = `
            <svg class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            <span>Memproses...</span>
          `;
        });
      }
    });
  </script>

</body>

</html>
