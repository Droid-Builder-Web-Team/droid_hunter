@extends('layouts.app')

@section('title', 'Documentation - Droid Hunter')

@section('content')
<div class="container">
    <div class="header">
        <h1>Documentation Center</h1>
        <p>Access the archives. Select your designation.</p>
    </div>

    <!-- Navigation -->
    <div style="margin-bottom: 3rem; display: flex; gap: 1rem; flex-wrap: wrap; justify-content: center;">
        <a href="{{ route('registry.index') }}" class="btn-galactic text-decoration-none">← REGISTRY</a>
    </div>

    <div style="display: flex; flex-direction: column; gap: 2.5rem; max-width: 800px; margin: 0 auto;">
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">
            <!-- Hunters Section -->
            <a href="{{ route('docs.hunters') }}" class="text-decoration-none" style="display: block;">
                <div class="droid-card" style="text-align: center; padding: 3rem; clip-path: polygon(0 0, 100% 0, 100% calc(100% - 30px), calc(100% - 30px) 100%, 0 100%); height: 100%; transition: transform 0.2s;">
                    <h2 style="color: var(--primary); margin-top: 0; text-transform: uppercase; border-bottom: 1px solid var(--panel-border); padding-bottom: 1rem;">
                        For Hunters
                    </h2>
                    <p style="line-height: 1.6; color: var(--text-primary); margin-top: 1.5rem;">
                        Field manuals, scanning guides, badge information, and privacy protocols. Everything you need to know about hunting droids in the wild.
                    </p>
                    <div style="margin-top: 2rem; color: var(--primary); font-weight: bold;">
                        ACCESS FILES →
                    </div>
                </div>
            </a>

            <!-- Builders Section -->
            <a href="{{ route('docs.builders') }}" class="text-decoration-none" style="display: block;">
                <div class="droid-card" style="text-align: center; padding: 3rem; clip-path: polygon(0 0, 100% 0, 100% calc(100% - 30px), calc(100% - 30px) 100%, 0 100%); height: 100%; transition: transform 0.2s;">
                    <h2 style="color: var(--secondary); margin-top: 0; text-transform: uppercase; border-bottom: 1px solid var(--panel-border); padding-bottom: 1rem;">
                        For Builders
                    </h2>
                    <p style="line-height: 1.6; color: var(--text-primary); margin-top: 1.5rem;">
                        Technical specifications, tag integration, droid registration, and builder portal guidelines. Connect your creation to the network.
                    </p>
                    <div style="margin-top: 2rem; color: var(--secondary); font-weight: bold;">
                        ACCESS FILES →
                    </div>
                </div>
            </a>
        </div>

    </div>
</div>
@endsection
