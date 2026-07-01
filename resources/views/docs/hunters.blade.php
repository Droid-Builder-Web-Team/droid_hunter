@extends('layouts.app')

@section('title', 'Hunter Documentation - Droid Hunter')

@section('content')
    <div class="container">
        <div class="header">
            <h1>Hunter Documentation</h1>
            <p>Field Operations & Scanning Protocols</p>
        </div>

        <!-- Navigation -->
        <div style="margin-bottom: 3rem; display: flex; gap: 1rem; flex-wrap: wrap; justify-content: center;">
            <a href="{{ route('docs.index') }}" class="btn-galactic text-decoration-none">← DOCS INDEX</a>
        </div>

        <div style="display: flex; flex-direction: column; gap: 2.5rem; max-width: 700px; margin: 0 auto;">

            <div class="droid-card"
                style="text-align: left; padding: 2.5rem; clip-path: polygon(0 0, 100% 0, 100% calc(100% - 30px), calc(100% - 30px) 100%, 0 100%);">
                <h2
                    style="color: var(--primary); margin-top: 0; text-transform: uppercase; border-bottom: 1px solid var(--panel-border); padding-bottom: 0.5rem;">
                    Scanning Droids
                </h2>
                <p style="line-height: 1.6; color: var(--text-primary);">
                    When encountering a registered droid, locate their NFC badge. Ensure your device's NFC capabilities are
                    active and hold your device near the scanner.
                </p>
                <ul style="line-height: 1.8; color: var(--text-primary);">
                    <li><strong>iOS Devices:</strong> Scanning is always active on newer iPhones. Tap the top of your device
                        to the badge.</li>
                    <li><strong>Android Devices:</strong> Ensure NFC is enabled in your device settings. Tap the center-back
                        of your device to the badge.</li>
                </ul>
            </div>

            <div class="droid-card"
                style="text-align: left; padding: 2.5rem; clip-path: polygon(0 0, 100% 0, 100% calc(100% - 30px), calc(100% - 30px) 100%, 0 100%);">
                <h2
                    style="color: var(--secondary); margin-top: 0; text-transform: uppercase; border-bottom: 1px solid var(--panel-border); padding-bottom: 0.5rem;">
                    Badges & Ranks
                </h2>
                <p style="line-height: 1.6; color: var(--text-primary);">
                    Successfully scanning droids earns you badges on their profile, indicating your interaction level:
                </p>
                <ul style="line-height: 1.8; color: var(--text-primary);">
                    <li><strong style="color: #cd7f32;">Bronze:</strong> First successful scan.</li>
                    <li><strong style="color: #c0c0c0;">Silver:</strong> Multiple scans on different occasions.</li>
                    <li><strong style="color: #ffd700;">Gold:</strong> Elite interaction status.</li>
                </ul>
            </div>

            <div class="droid-card"
                style="text-align: left; padding: 2.5rem; clip-path: polygon(0 0, 100% 0, 100% calc(100% - 30px), calc(100% - 30px) 100%, 0 100%);">
                <h2
                    style="color: var(--success); margin-top: 0; text-transform: uppercase; border-bottom: 1px solid var(--panel-border); padding-bottom: 0.5rem;">
                    Privacy & Data
                </h2>
                <p style="line-height: 1.6; color: var(--text-primary);">
                    Your privacy is paramount. We do not track your location or use your data for marketing. Guest accounts
                    use localized cookies. Registered accounts only require an email and nickname for recovery purposes.
                </p>
            </div>

        </div>
    </div>
@endsection