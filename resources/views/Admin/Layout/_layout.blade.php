@if(request()->header('X-Admin-Partial') === 'true')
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
  <title>@yield('title', 'Admin') - PawonTani</title>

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
  @include('Admin.Layout._sidebar')

  <!-- Main Content Wrapper (shifted by 230px on desktop lg:ml-[230px]) -->
  <div class="admin-shell-content flex-1 flex flex-col min-w-0 min-h-screen">

    <!-- Include Header (64px high) -->
    @include('Admin.Layout._header')

    <!-- Main Page Body -->
    <div class="relative flex-1 min-h-0">
      <main id="admin-content" data-admin-content class="h-full min-w-0 overflow-x-hidden overflow-y-auto p-4 sm:p-6 lg:p-8">
        @yield('content')
      </main>

      <div id="admin-loading" class="hidden fixed inset-0 z-[100] items-center justify-center bg-[#FAF9F5]/80 backdrop-blur-[2px] transition-opacity duration-200">
        <div class="flex items-center gap-3 rounded-2xl border border-stone-200 bg-white px-5 py-3.5 text-sm font-semibold text-stone-700 shadow-lg">
          <span class="h-5 w-5 animate-spin rounded-full border-2 border-stone-300 border-t-[#4D9830]"></span>
          <span>Memuat halaman...</span>
        </div>
      </div>
    </div>

  </div>

  <!-- Global Admin Scripts -->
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

      const adminContent = document.querySelector('[data-admin-content]');
      const adminLoading = document.getElementById('admin-loading');
      const adminFullPagePaths = new Set(['/admin/pengurus', '/admin/anggota']);
      const isAdminNavigation = (link) => {
        if (!link || link.getAttribute('href') === '#') return false;
        const url = new URL(link.href, window.location.origin);
        return url.origin === window.location.origin
          && url.pathname.startsWith('/admin/')
          && !adminFullPagePaths.has(url.pathname);
      };

      function updateAdminNavigation(url) {
        const currentPath = new URL(url, window.location.origin).pathname;
        let activeLabel = 'Pengurus';

        document.querySelectorAll('#sidebar nav a[href]').forEach((link) => {
          if (link.getAttribute('href') === '#') return;
          const linkPath = new URL(link.href, window.location.origin).pathname;
          const isActive = linkPath === currentPath || (linkPath === '/admin/edukasi/artikel' && currentPath.startsWith('/admin/edukasi/artikel/'));

          link.classList.remove('bg-[#EBF6E0]', 'text-[#4D9830]', 'text-[#4A6030]');
          link.classList.toggle('bg-emerald-50', isActive);
          link.classList.toggle('text-emerald-800', isActive);
          link.classList.toggle('font-semibold', isActive);
          link.classList.toggle('text-stone-600', !isActive);
          link.classList.toggle('hover:bg-stone-100/80', !isActive);
          link.classList.toggle('hover:text-slate-900', !isActive);

          const icon = link.querySelector('[data-lucide]');
          if (icon) {
            icon.classList.remove('text-[#4D9830]', 'text-[#4A6030]', 'group-hover:text-[#1A2D10]');
            icon.classList.toggle('text-emerald-700', isActive);
            icon.classList.toggle('text-stone-500', !isActive);
            icon.classList.toggle('group-hover:text-slate-900', !isActive);
          }

          if (isActive) {
            activeLabel = link.querySelector('span')?.textContent.trim() || link.textContent.trim() || activeLabel;
            link.closest('details')?.setAttribute('open', '');
          }
        });

        const currentAdminLink = Array.from(document.querySelectorAll('#sidebar nav a[href], header a[href]')).find((link) => {
          if (link.getAttribute('href') === '#') return false;
          return new URL(link.href, window.location.origin).pathname === currentPath;
        });
        if (currentAdminLink?.dataset.adminTitle) {
          activeLabel = currentAdminLink.dataset.adminTitle;
        }

        const educationDetails = document.querySelector('#sidebar details[data-education-menu]');
        if (educationDetails) educationDetails.open = currentPath.startsWith('/admin/edukasi/');

        const pageTitle = document.querySelector('[data-admin-page-title]');
        if (pageTitle) pageTitle.textContent = activeLabel;
        document.title = `${activeLabel} - PawonTani`;
      }

      function runContentScripts() {
        if (!adminContent) return;
        adminContent.querySelectorAll('script').forEach((oldScript) => {
          const newScript = document.createElement('script');
          Array.from(oldScript.attributes).forEach((attribute) => {
            newScript.setAttribute(attribute.name, attribute.value);
          });
          newScript.textContent = oldScript.textContent;
          oldScript.replaceWith(newScript);
        });
        if (window.lucide) window.lucide.createIcons();
      }

      async function loadAdminContent(url, addHistory = true) {
        if (!adminContent) return;
        adminContent.classList.add('opacity-60', 'pointer-events-none');
        if (adminLoading) {
          adminLoading.classList.remove('hidden');
          adminLoading.classList.add('flex');
        }

        try {
          const response = await fetch(url, {
            headers: {
              'X-Admin-Partial': 'true',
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

          if (!response.ok) throw new Error(`HTTP ${response.status}`);
          const htmlText = await response.text();

          // Deteksi pengaman: jika konten yang diterima adalah form login PawonTani
          if (htmlText.includes('Masuk ke PawonTani') && htmlText.includes('name="password"')) {
            window.location.href = '{{ route("login") }}';
            return;
          }

          document.querySelectorAll('[data-page-modal]').forEach((el) => el.remove());
          adminContent.innerHTML = htmlText;
          runContentScripts();
          updateAdminNavigation(url);
          if (addHistory) window.history.pushState({}, '', url);
        } catch (error) {
          window.location.assign(url);
        } finally {
          adminContent.classList.remove('opacity-60', 'pointer-events-none');
          if (adminLoading) {
            adminLoading.classList.add('hidden');
            adminLoading.classList.remove('flex');
          }
        }
      }

      document.addEventListener('click', (event) => {
        const link = event.target.closest('a[href]');
        if (!link || link.getAttribute('href') === '#') return;

        // Jangan tangkap tautan file. Preview PDF/JPG harus terbuka di tab baru,
        // sedangkan unduhan harus diterima browser sebagai file, bukan HTML parsial.
        if (link.target === '_blank' || link.hasAttribute('download') || link.hasAttribute('data-no-admin-ajax')) return;
        if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || event.button !== 0) return;

        const url = new URL(link.href, window.location.origin);
        if (url.origin !== window.location.origin || !url.pathname.startsWith('/admin/')) return;

        if (!isAdminNavigation(link)) {
          if (adminContent) adminContent.classList.add('opacity-60', 'pointer-events-none');
          if (adminLoading) {
            adminLoading.classList.remove('hidden');
            adminLoading.classList.add('flex');
          }
          document.getElementById('sidebar-backdrop')?.classList.add('hidden');
          document.getElementById('sidebar')?.classList.add('-translate-x-full');
          return;
        }

        event.preventDefault();
        loadAdminContent(url.href);
        document.getElementById('sidebar-backdrop')?.classList.add('hidden');
        document.getElementById('sidebar')?.classList.add('-translate-x-full');
      });

      window.addEventListener('pageshow', () => {
        if (adminContent) adminContent.classList.remove('opacity-60', 'pointer-events-none');
        if (adminLoading) {
          adminLoading.classList.add('hidden');
          adminLoading.classList.remove('flex');
        }
      });

      window.addEventListener('popstate', () => loadAdminContent(window.location.href, false));
      updateAdminNavigation(window.location.href);
    });
  </script>

  @stack('scripts')
</body>

</html>
@endif
