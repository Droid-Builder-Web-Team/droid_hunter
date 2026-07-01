@extends('layouts.app')

@section('title', 'Builder Documentation - Droid Hunter')

@section('content')
    <div class="container">
        <div class="header">
            <h1>Builder Documentation</h1>
            <p>Droid Registration & Tag Integration</p>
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
                    System Overview
                </h2>
                <p style="line-height: 1.6; color: var(--text-primary);">
                    The Droid Hunter system allows members of the public to interact with your droid using NFC technology.
                    When scanned, the system logs the encounter and displays your droid's profile to the user.
                </p>
            </div>

            <div class="droid-card"
                style="text-align: left; padding: 2.5rem; clip-path: polygon(0 0, 100% 0, 100% calc(100% - 30px), calc(100% - 30px) 100%, 0 100%);">
                <h2
                    style="color: var(--secondary); margin-top: 0; text-transform: uppercase; border-bottom: 1px solid var(--panel-border); padding-bottom: 0.5rem;">
                    Registering a Droid
                </h2>
                <p style="line-height: 1.6; color: var(--text-primary);">
                    To add your droid to the network, you must first be registered on the Droid Builders portal. Once
                    authenticated:
                </p>
                <ol style="line-height: 1.8; color: var(--text-primary);">
                    <li>Navigate to the Builder Portal.</li>
                    <li>Select one of your droids.</li>
                    <li>Ensure the droid's profile is set to public at the top of the page.</li>
                    <li>Submit your droid's specifications and back-story.</li>
                    <li>Upload high-quality images of your build.</li>
                    <li>If your droid's profile is public, a URL will be shown on the droid page.</li>
                    <li>When using an Android phone, there will be a button that say Write NFC Tag, click that and present a
                        blank tag to the back of your phone.</li>
                    <li>Apple/iOS users will need a third party NFC writer app, just write the URL from the profile page
                        using it.</li>
                </ol>
            </div>

            <div class="droid-card"
                style="text-align: left; padding: 2.5rem; clip-path: polygon(0 0, 100% 0, 100% calc(100% - 30px), calc(100% - 30px) 100%, 0 100%);">
                <h2
                    style="color: var(--success); margin-top: 0; text-transform: uppercase; border-bottom: 1px solid var(--panel-border); padding-bottom: 0.5rem;">
                    NFC Tag Integration
                </h2>
                <p style="line-height: 1.6; color: var(--text-primary);">
                    Once assigned, your NFC tag needs to be mounted on your droid.
                </p>
                <ul style="line-height: 1.8; color: var(--text-primary);">
                    <li><strong>Placement:</strong> Mount the tag in a neasily accessible location. Behind the radar eye for
                        instance, or on the back of a shoulder</li>
                    <li><strong>Material:</strong> Ensure no metal is directly behind or covering the tag, as this will
                        block the NFC signal. (Anti-metal tags can be used and stuck to a metal surface)</li>
                    <li><strong>Testing:</strong> Always test the tag with both iOS and Android devices before a major
                        event.</li>
                </ul>
            </div>

        </div>
    </div>
@endsection