@if(request()->header('X-Pengurus-Partial') === 'true')
  @yield('content')
  @stack('styles')
  @stack('scripts')
@else
<!DOCTYPE html>
<html lang="id" class="h-full">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link rel="icon" type="image/png" href="{{ asset('images/Logo.png') }}">
  <title>@yield('title', 'Pengurus') - PawonTani</title>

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
      background-color: #FAF9F5;
    }

    /* Custom scrollbar for clean administrative tables */
    ::-webkit-scrollbar {
      width: 6px;
      height: 6px;
    }
    ::-webkit-scrollbar-track {
      background: #FAF9F5;
    }
    ::-webkit-scrollbar-thumb {
      background: #d6d3d1;
      border-radius: 9999px;
    }
    ::-webkit-scrollbar-thumb:hover {
      background: #a8a29e;
    }
  </style>

  @stack('styles')
</head>

<body class="min-h-full flex bg-[#FAF9F5] text-slate-800 antialiased selection:bg-emerald-200 selection:text-emerald-900">

  <!-- Include Sidebar (230px wide) -->
  @include('Pengurus.Layout._sidebar')

  <!-- Main Content Wrapper (shifted by 230px on desktop lg:ml-[230px]) -->
  <div class="pengurus-shell-content flex-1 flex flex-col min-w-0 min-h-screen">

    <!-- Include Header (64px high) -->
    @include('Pengurus.Layout._header')

    <!-- Main Page Body -->
    <div class="relative flex-1 min-h-0">
      <main id="pengurus-content" data-pengurus-content class="h-full min-w-0 overflow-x-hidden overflow-y-auto p-4 sm:p-6 lg:p-8">
        @yield('content')
      </main>

      <div id="pengurus-loading" class="hidden fixed inset-0 z-[100] items-center justify-center bg-[#FAF9F5]/80 backdrop-blur-[2px] transition-opacity duration-200">
        <div class="flex items-center gap-3 rounded-2xl border border-stone-200 bg-white px-5 py-3.5 text-sm font-semibold text-stone-700 shadow-lg">
          <span class="h-5 w-5 animate-spin rounded-full border-2 border-stone-300 border-t-[#4D9830]"></span>
          <span>Memuat halaman...</span>
        </div>
      </div>
    </div>

  </div>

  <!-- Global Pengurus Scripts -->
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      // 1. Initialize Lucide Icons
      if (window.lucide) {
        window.lucide.createIcons();
      }

      // 2. Mobile Sidebar Drawer Logic
      const sidebar = document.getElementById('sidebar');
      const backdrop = document.getElementById('sidebar-backdrop');
      const openBtn = document.getElementById('sidebar-open-btn');
      const closeBtn = document.getElementById('sidebar-close-btn');

      function openSidebar() {
        if (!sidebar || !backdrop) return;
        sidebar.classList.remove('-translate-x-full');
        backdrop.classList.remove('hidden');
      }

      function closeSidebar() {
        if (!sidebar || !backdrop) return;
        sidebar.classList.add('-translate-x-full');
        backdrop.classList.add('hidden');
      }

      if (openBtn) openBtn.addEventListener('click', openSidebar);
      if (closeBtn) closeBtn.addEventListener('click', closeSidebar);
      if (backdrop) backdrop.addEventListener('click', closeSidebar);

      document.querySelectorAll('[data-dropdown-trigger]').forEach((trigger) => {
        trigger.addEventListener('click', (event) => {
          event.stopPropagation();
          const dropdown = document.getElementById(trigger.dataset.dropdownTrigger);
          if (!dropdown) return;

          document.querySelectorAll('[data-header-dropdown] > div[id]').forEach((item) => {
            if (item !== dropdown) item.classList.add('hidden');
          });
          dropdown.classList.toggle('hidden');
        });
      });

      document.addEventListener('click', (event) => {
        if (!event.target.closest('[data-header-dropdown]')) {
          document.querySelectorAll('[data-header-dropdown] > div[id]').forEach((dropdown) => {
            dropdown.classList.add('hidden');
          });
        }
      });

      const pengurusContent = document.querySelector('[data-pengurus-content]');
      const pengurusLoading = document.getElementById('pengurus-loading');
      const pengurusLinks = document.querySelectorAll('#sidebar nav a[href], header a[href]');

      function updatePengurusNavigation(url) {
        const currentPath = new URL(url, window.location.origin).pathname;
        let activeLabel = 'Pengurus';

        document.querySelectorAll('#sidebar nav a[href]').forEach((link) => {
          if (link.getAttribute('href') === '#') return;
          const linkPath = new URL(link.href, window.location.origin).pathname;
          const isActive = linkPath === currentPath;

          link.classList.toggle('bg-emerald-50', isActive);
          link.classList.toggle('text-emerald-800', isActive);
          link.classList.toggle('font-semibold', isActive);
          link.classList.toggle('text-stone-600', !isActive);

          const icon = link.querySelector('[data-lucide]');
          if (icon) {
            icon.classList.toggle('text-emerald-700', isActive);
            icon.classList.toggle('text-stone-600', !isActive);
            icon.classList.toggle('group-hover:text-slate-900', !isActive);
          }

          if (isActive) {
            activeLabel = link.querySelector('span')?.textContent.trim() || link.textContent.trim() || activeLabel;
          }
        });

        const currentPengurusLink = Array.from(document.querySelectorAll('#sidebar nav a[href], header a[href]')).find((link) => {
          if (link.getAttribute('href') === '#') return false;
          return new URL(link.href, window.location.origin).pathname === currentPath;
        });
        if (currentPengurusLink?.dataset.pengurusTitle) {
          activeLabel = currentPengurusLink.dataset.pengurusTitle;
        }

        const pageTitle = document.querySelector('[data-pengurus-page-title]');
        if (pageTitle) pageTitle.textContent = activeLabel;
        document.title = `${activeLabel} - PawonTani`;
      }

      function runContentScripts() {
        if (!pengurusContent) return;
        pengurusContent.querySelectorAll('script').forEach((oldScript) => {
          const newScript = document.createElement('script');
          Array.from(oldScript.attributes).forEach((attribute) => {
            newScript.setAttribute(attribute.name, attribute.value);
          });
          newScript.textContent = oldScript.textContent;
          oldScript.replaceWith(newScript);
        });
        if (window.lucide) window.lucide.createIcons();
      }

      const pengurusFullPagePaths = new Set(['/pengurus/anggota']);

      async function loadPengurusContent(url, addHistory = true) {
        if (!pengurusContent) {
          window.location.assign(url);
          return;
        }
        pengurusContent.classList.add('opacity-60', 'pointer-events-none');
        if (pengurusLoading) {
          pengurusLoading.classList.remove('hidden');
          pengurusLoading.classList.add('flex');
        }

        try {
          const response = await fetch(url, {
            headers: {
              'X-Pengurus-Partial': 'true',
              'Accept': 'text/html'
            }
          });

          // Jika session habis (redirect ke halaman login atau status 401/redirected)
          if (response.redirected && response.url.includes('/login')) {
            window.location.href = response.url;
            return;
          }
          if (response.status === 401 || response.headers.get('X-Session-Expired') === 'true') {
            window.location.href = '{{ route("login") }}';
            return;
          }

          if (!response.ok) {
            console.error('Pengurus partial load failed with status:', response.status);
            window.location.assign(url);
            return;
          }

          const htmlText = await response.text();

          if (!htmlText || htmlText.trim().length === 0) {
            console.error('Pengurus partial load returned empty response');
            window.location.assign(url);
            return;
          }

          // Deteksi pengaman: jika konten yang diterima adalah form login PawonTani
          if (htmlText.includes('Masuk ke PawonTani') && htmlText.includes('name="password"')) {
            window.location.href = '{{ route("login") }}';
            return;
          }

          document.querySelectorAll('[data-page-modal]').forEach((el) => el.remove());
          pengurusContent.innerHTML = htmlText;
          runContentScripts();
          updatePengurusNavigation(url);
          if (addHistory) window.history.pushState({}, '', url);
        } catch (error) {
          console.error('Pengurus partial load error:', error);
          window.location.assign(url);
        } finally {
          pengurusContent.classList.remove('opacity-60', 'pointer-events-none');
          if (pengurusLoading) {
            pengurusLoading.classList.add('hidden');
            pengurusLoading.classList.remove('flex');
          }
        }
      }

      pengurusLinks.forEach((link) => {
        link.addEventListener('click', (event) => {
          if (link.getAttribute('href') === '#') return;
          const url = new URL(link.href, window.location.origin);
          if (url.origin !== window.location.origin || !url.pathname.startsWith('/pengurus/')) return;
          if (pengurusFullPagePaths.has(url.pathname)) return;
          event.preventDefault();
          loadPengurusContent(url.href);
          document.getElementById('sidebar-backdrop')?.classList.add('hidden');
          document.getElementById('sidebar')?.classList.add('-translate-x-full');
        });
      });

      window.addEventListener('popstate', () => loadPengurusContent(window.location.href, false));
      updatePengurusNavigation(window.location.href);
    });
  </script>

  <!-- Portal target: modals are injected here as direct children of <body> -->

  @stack('scripts')
</body>

</html>
@endif
