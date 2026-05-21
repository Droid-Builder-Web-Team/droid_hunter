<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>@yield('title', config('app.name', 'Droid Hunter'))</title>
    
    <!-- PWA Manifest & Meta -->
    <meta name="theme-color" content="#05070a">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <link rel="manifest" href="{{ asset('build/manifest.webmanifest') }}?v=2">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body>
    @yield('content')

    <!-- PWA Install Banner -->
    <div id="pwa-install-banner" style="display: none; position: fixed; bottom: 20px; left: 50%; transform: translateX(-50%); width: 90%; max-width: 400px; background: var(--panel-bg); border: 1px solid var(--primary); padding: 1rem; z-index: 9999; box-shadow: 0 0 20px var(--primary-glow); clip-path: polygon(5% 0, 100% 0, 100% 80%, 95% 100%, 0 100%, 0 20%);">
        <div style="display: flex; align-items: center; gap: 1rem;">
            <div style="width: 40px; height: 40px; background: var(--primary); display: flex; align-items: center; justify-content: center; clip-path: polygon(50% 0%, 100% 25%, 100% 75%, 50% 100%, 0% 75%, 0% 25%);">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--bg-color)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
            </div>
            <div style="flex: 1;">
                <h4 style="margin: 0; color: var(--primary); font-size: 1rem; text-transform: uppercase;">{{ __('Install Droid Hunter') }}</h4>
                <p style="margin: 0; font-size: 0.8rem; color: var(--text-secondary);">{{ __('Add to home screen for the full experience') }}</p>
            </div>
            <button onclick="window.dispatchEvent(new CustomEvent('pwa-install-triggered'))" class="btn-galactic" style="font-size: 0.7rem; padding: 0.4rem 0.8rem;">{{ __('Install') }}</button>
            <button onclick="dismissPwaBanner()" style="background: none; border: none; color: var(--text-secondary); cursor: pointer; font-size: 1.2rem;">&times;</button>
        </div>
    </div>

    <footer style="text-align: center; padding: 2rem; border-top: 1px solid rgba(255,255,255,0.05); margin-top: 4rem;">
        <div id="pwa-install-button-container" style="display: none; margin-bottom: 2rem;">
            <button onclick="window.dispatchEvent(new CustomEvent('pwa-install-triggered'))" class="btn-galactic" style="font-size: 0.8rem;">{{ __('INSTALL_DATALINK_APP') }}</button>
            <p style="font-size: 0.7rem; color: var(--text-secondary); margin-top: 0.5rem; text-transform: uppercase; letter-spacing: 1px;">{{ __('Install the Droid Hunter web app directly to your device') }}</p>
        </div>
        
        <a href="https://droidbuilders.uk/charity" target="_blank" rel="noopener noreferrer" style="color: var(--text-secondary); text-decoration: none; font-size: 0.8rem; letter-spacing: 1px; display: inline-flex; align-items: center; gap: 0.5rem; transition: color 0.3s ease; opacity: 0.7;" onmouseover="this.style.opacity='1'; this.style.color='var(--primary)'" onmouseout="this.style.opacity='0.7'; this.style.color='var(--text-secondary)'">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
            {{ __('SUPPORT OUR CHARITY') }}
        </a>
    </footer>

    <script>
        function dismissPwaBanner() {
            document.getElementById('pwa-install-banner').style.display = 'none';
            localStorage.setItem('pwa-banner-dismissed', 'true');
        }

        window.addEventListener('pwa-installable', () => {
            const banner = document.getElementById('pwa-install-banner');
            const footerBtn = document.getElementById('pwa-install-button-container');
            
            if (banner && !localStorage.getItem('pwa-banner-dismissed')) {
                banner.style.display = 'block';
            }
            if (footerBtn) {
                footerBtn.style.display = 'block';
            }
        });

        window.addEventListener('pwa-installed', () => {
            const banner = document.getElementById('pwa-install-banner');
            const footerBtn = document.getElementById('pwa-install-button-container');
            
            if (banner) banner.style.display = 'none';
            if (footerBtn) footerBtn.style.display = 'none';
        });
    </script>
    
    @stack('scripts')
</body>
</html>
