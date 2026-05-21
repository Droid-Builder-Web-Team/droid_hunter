@extends('layouts.app')

@section('title', 'Event Report - ' . $eventName . ' - Command Center')

@section('content')
<div class="container">
    <div class="header">
        <h1>Event Intel</h1>
        <p>Operational Data for: <span style="color: var(--primary);">{{ $eventName }}</span></p>
    </div>

    <!-- Navigation -->
    <div style="margin-bottom: 2rem; display: flex; gap: 1rem; flex-wrap: wrap;">
        <a href="{{ route('admin.stats') }}" class="btn-galactic">← Back to Command Center</a>
    </div>

    <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); margin-bottom: 3rem;">
        <div class="droid-card" style="clip-path: polygon(10% 0, 100% 0, 100% 90%, 90% 100%, 0 100%, 0 10%);">
            <h3 style="color: var(--primary); font-size: 2.5rem; margin: 0; text-shadow: 0 0 10px var(--primary-glow);">{{ number_format($totalScans) }}</h3>
            <p style="color: var(--text-secondary); text-transform: uppercase; font-weight: 600; font-size: 0.9rem; letter-spacing: 1px;">Total Scans</p>
        </div>

        <div class="droid-card" style="clip-path: polygon(10% 0, 100% 0, 100% 90%, 90% 100%, 0 100%, 0 10%);">
            <h3 style="color: var(--secondary); font-size: 2.5rem; margin: 0; text-shadow: 0 0 10px var(--secondary-glow);">{{ number_format($uniqueDroids) }}</h3>
            <p style="color: var(--text-secondary); text-transform: uppercase; font-weight: 600; font-size: 0.9rem; letter-spacing: 1px;">Unique Droids Spotted</p>
        </div>

        <div class="droid-card" style="clip-path: polygon(10% 0, 100% 0, 100% 90%, 90% 100%, 0 100%, 0 10%);">
            <h3 style="color: var(--success); font-size: 2.5rem; margin: 0; text-shadow: 0 0 10px rgba(0,255,170,0.3);">{{ number_format($uniquePlayers) }}</h3>
            <p style="color: var(--text-secondary); text-transform: uppercase; font-weight: 600; font-size: 0.9rem; letter-spacing: 1px;">Active Hunters</p>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 2rem;">
        
        <!-- Scans Per Hour -->
        <div class="specs-grid" style="padding: 1.5rem; position: relative;">
            <div style="position: absolute; top: 0; left: 0; width: 30px; height: 30px; border-top: 2px solid var(--primary); border-left: 2px solid var(--primary); opacity: 0.5;"></div>
            <div style="position: absolute; bottom: 0; right: 0; width: 30px; height: 30px; border-bottom: 2px solid var(--primary); border-right: 2px solid var(--primary); opacity: 0.5;"></div>
            
            <h2 style="color: var(--primary); text-transform: uppercase; font-size: 1.2rem; border-bottom: 1px solid var(--panel-border); padding-bottom: 0.5rem; margin-top: 0;">Activity Timeline (Scans per Hour)</h2>
            
            @if($scansPerHour->count() > 0)
                <div style="margin-top: 1.5rem; height: 300px; position: relative;">
                    <canvas id="timelineChart"></canvas>
                </div>
                
                @php
                    $labels = [];
                    $data = [];
                    foreach($scansPerHour as $hour => $count) {
                        $labels[] = \Carbon\Carbon::parse($hour)->format('M j, g A');
                        $data[] = $count;
                    }
                @endphp
                
                <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        const ctx = document.getElementById('timelineChart').getContext('2d');
                        
                        const primaryColor = '#00ffaa';
                        const gridColor = 'rgba(255,255,255,0.05)';
                        const textColor = 'rgba(255,255,255,0.5)';
                        
                        new Chart(ctx, {
                            type: 'line',
                            data: {
                                labels: {!! json_encode($labels) !!},
                                datasets: [{
                                    label: 'Scans',
                                    data: {!! json_encode($data) !!},
                                    borderColor: primaryColor,
                                    backgroundColor: 'rgba(0, 255, 170, 0.1)',
                                    borderWidth: 2,
                                    pointBackgroundColor: primaryColor,
                                    pointBorderColor: '#000',
                                    pointBorderWidth: 1,
                                    pointRadius: 4,
                                    pointHoverRadius: 6,
                                    fill: true,
                                    tension: 0.3
                                }]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                plugins: {
                                    legend: { display: false },
                                    tooltip: {
                                        backgroundColor: 'rgba(0,0,0,0.8)',
                                        titleColor: primaryColor,
                                        borderColor: primaryColor,
                                        borderWidth: 1
                                    }
                                },
                                scales: {
                                    x: {
                                        grid: { color: gridColor, drawBorder: false },
                                        ticks: { color: textColor, maxTicksLimit: 8 }
                                    },
                                    y: {
                                        beginAtZero: true,
                                        grid: { color: gridColor, drawBorder: false },
                                        ticks: { color: textColor, precision: 0 }
                                    }
                                }
                            }
                        });
                    });
                </script>
            @else
                <p style="color: var(--text-secondary); font-style: italic; font-size: 0.9rem;">No timeline data available.</p>
            @endif
        </div>

        <!-- Most Scanned Droids -->
        <div class="specs-grid" style="padding: 1.5rem; position: relative;">
            <div style="position: absolute; top: 0; left: 0; width: 30px; height: 30px; border-top: 2px solid var(--secondary); border-left: 2px solid var(--secondary); opacity: 0.5;"></div>
            <div style="position: absolute; bottom: 0; right: 0; width: 30px; height: 30px; border-bottom: 2px solid var(--secondary); border-right: 2px solid var(--secondary); opacity: 0.5;"></div>
            
            <h2 style="color: var(--secondary); text-transform: uppercase; font-size: 1.2rem; border-bottom: 1px solid var(--panel-border); padding-bottom: 0.5rem; margin-top: 0;">Top Droids (This Event)</h2>
            
            @if(count($mostScannedDroids) > 0)
                <div style="display: flex; flex-direction: column; gap: 0.8rem; margin-top: 1rem;">
                    @foreach($mostScannedDroids as $index => $droid)
                        <div style="display: flex; align-items: center; gap: 1rem; border-bottom: 1px solid rgba(255,255,255,0.05); padding-bottom: 0.5rem;">
                            <span style="color: var(--text-secondary); font-size: 1.2rem; font-weight: 700; width: 20px;">#{{ $index + 1 }}</span>
                            <span style="color: var(--text-primary); font-weight: 500; flex: 1;">{{ $droid['name'] }}</span>
                            <span class="rarity-tag {{ $index == 0 ? 'legendary' : ($index < 3 ? 'rare' : 'common') }}">{{ $droid['total'] }} spots</span>
                        </div>
                    @endforeach
                </div>
            @else
                <p style="color: var(--text-secondary); font-style: italic; font-size: 0.9rem;">No droid scan data available.</p>
            @endif
        </div>
        
    </div>
</div>
@endsection
