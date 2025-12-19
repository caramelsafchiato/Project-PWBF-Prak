<!DOCTYPE html>
<html lang="en">

{{-- Include Head (Meta, CSS, Title) --}}
@include('layouts.lte.head')

<body class="layout-fixed sidebar-expand-lg sidebar-open bg-body-tertiary">
    
    <div class="app-wrapper">
        
        {{-- Navbar (Top) --}}
        @include('layouts.lte.navbar')
        
        {{-- Sidebar (Left) --}}
        @include('layouts.lte.sidebar')
        
        {{-- Main Content Wrapper --}}
        <main class="app-main">
            
            {{-- 
                PERUBAHAN PENTING:
                Kita hapus div class="app-content-header" dan "app-content" di sini.
                Biarkan child view (halaman masing-masing) yang mengaturnya.
                Ini supaya fleksibel dan tidak dobel padding.
            --}}
            
            @yield('content')

        </main>
        {{-- End Main Content --}}

        {{-- Footer --}}
        @include('layouts.lte.footer')
        
    </div>
    <script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/browser/overlayscrollbars.browser.es6.min.js" crossorigin="anonymous"></script>
    
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" crossorigin="anonymous"></script>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" crossorigin="anonymous"></script>
    
    <script src="{{ asset('assets/js/adminlte.js') }}"></script>

    {{-- Script Scrollbar Sidebar --}}
    <script>
        const SELECTOR_SIDEBAR_WRAPPER = '.sidebar-wrapper';
        const Default = {
            scrollbarTheme: 'os-theme-light',
            scrollbarAutoHide: 'leave',
            scrollbarClickScroll: true,
        };
        document.addEventListener('DOMContentLoaded', function () {
            const sidebarWrapper = document.querySelector(SELECTOR_SIDEBAR_WRAPPER);
            if (sidebarWrapper && OverlayScrollbarsGlobal?.OverlayScrollbars !== undefined) {
                OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
                    scrollbars: {
                        theme: Default.scrollbarTheme,
                        autoHide: Default.scrollbarAutoHide,
                        clickScroll: Default.scrollbarClickScroll,
                    },
                });
            }
        });
    </script>

    {{-- Stack Script: Untuk jaga-jaga jika ada halaman butuh JS khusus --}}
    @stack('scripts')

</body>
</html>