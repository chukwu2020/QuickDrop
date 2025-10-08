@extends('layout.trackView')

@section('content')
<style>
    /* Custom Animations */
    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
    }
    
    @keyframes glow {
        0%, 100% { box-shadow: 0 0 5px rgba(99, 102, 241, 0.5); }
        50% { box-shadow: 0 0 20px rgba(99, 102, 241, 0.8); }
    }
    
    @keyframes slideInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.7; }
    }
    
    @keyframes bounceIn {
        0% { transform: scale(0.3); opacity: 0; }
        50% { transform: scale(1.05); }
        70% { transform: scale(0.9); }
        100% { transform: scale(1); opacity: 1; }
    }

    @keyframes blinkRed {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.3; transform: scale(1.1); }
    }

    @keyframes markerBlink {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.4; }
    }

    /* Custom Styles */
    .floating { animation: float 3s ease-in-out infinite; }
    .glowing { animation: glow 2s ease-in-out infinite; }
    .slide-in-up { animation: slideInUp 0.6s ease-out; }
    .bounce-in { animation: bounceIn 0.8s ease-out; }
    .pulse-loader { animation: pulse 1.5s ease-in-out infinite; }
    .blink-red { animation: blinkRed 1.5s ease-in-out infinite; }
    
    .map-container {
        position: relative;
        overflow: hidden;
        border-radius: 12px;
    }
    
    .floating-card {
        backdrop-filter: blur(10px);
        background: rgba(255, 255, 255, 0.95);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }
    
    .status-indicator {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        display: inline-block;
        margin-right: 6px;
        animation: pulse 2s infinite;
    }
    
    .status-active { background: #10b981; }
    .status-inactive { background: #6b7280; }
    
    .package-icon {
        filter: drop-shadow(0 4px 6px rgba(0, 0, 0, 0.1));
    }

    /* Full Width Layout */
    .full-width-content {
        width: 100%;
        padding: 0 1rem;
    }

    /* Compact Sizing - NO GAPS */
    .compact-banner {
        padding: 3rem 0;
        margin-bottom: 0 !important;
    }

    .compact-title {
        font-size: 2.5rem;
        margin-bottom: 0.75rem;
    }

    .compact-subtitle {
        font-size: 1rem;
    }

    .compact-section {
        padding: 0;
        margin-top: 0 !important;
    }

    .compact-card {
        padding: 1.25rem;
    }

    .compact-heading {
        font-size: 1.5rem;
        margin-bottom: 1rem;
    }

    .compact-text {
        font-size: 0.875rem;
    }

    .compact-table td {
        padding: 0.75rem 1rem;
        font-size: 0.875rem;
    }

    /* Flexbox centering */
    .min-h-screen-main {
        min-height: 100vh;
        display: flex;
        flex-direction: column;
    }

    .content-wrapper {
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 0 !important;
    }

    .main-content {
        flex: 1;
        display: flex;
        flex-direction: column;
        justify-content: center;
        margin-top: -15rem !important;
        padding-top: 0 !important;
        gap: 0 !important;
    }

    /* Location Icon - Bigger and Blinking */
    .location-icon-blink {
        width: 1.5rem;
        height: 1.5rem;
        color: #ef4444;
        animation: blinkRed 1.5s ease-in-out infinite;
        flex-shrink: 0;
    }

    /* Timeline Styles */
    .timeline-container {
        position: relative;
        padding: 0 1rem;
    }

    .timeline-dot {
        width: 14px;
        height: 14px;
        border: 3px solid white;
        box-shadow: 0 0 0 2px currentColor;
    }

    /* Location Popup Styles */
    .location-popup {
        position: absolute;
        top: 10px;
        left: 50%;
        transform: translateX(-50%);
        background: white;
        padding: 8px 12px;
        border-radius: 8px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        border: 2px solid #ef4444;
        z-index: 1000;
        max-width: 80%;
        text-align: center;
        animation: slideInUp 0.5s ease-out;
    }

    .location-popup::after {
        content: '';
        position: absolute;
        bottom: -8px;
        left: 50%;
        transform: translateX(-50%);
        width: 0;
        height: 0;
        border-left: 8px solid transparent;
        border-right: 8px solid transparent;
        border-top: 8px solid #ef4444;
    }

    .popup-content {
        display: flex;
        align-items: center;
        gap: 6px;
        font-weight: 600;
        color: #1f2937;
    }
</style>

<!-- Main Content Wrapper -->
<div class="min-h-screen-main">
    <div class="content-wrapper">
        {{-- Compact Banner --}}
        <div class="text-center bg-cover bg-center text-white relative overflow-hidden compact-banner" style="background-image: url('/assets/img/page-banner.jpg'); padding: 80px 0; background-position: center;">
            <div class="absolute inset-0 bg-black opacity-20"></div>
            
            <div class="absolute top-0 left-0 w-full h-full overflow-hidden pointer-events-none">
                <div class="absolute -top-24 -left-24 w-48 h-48 bg-white rounded-full opacity-10 floating" style="animation-delay: -1s;"></div>
                <div class="absolute -bottom-12 -right-12 w-32 h-32 bg-white rounded-full opacity-10 floating" style="animation-delay: -2s;"></div>
                <div class="absolute top-1/2 right-1/4 w-16 h-16 bg-yellow-300 rounded-full opacity-20 floating" style="animation-delay: -1.5s;"></div>
            </div>

            <div class="full-width-content relative z-10">
                <div class="floating mb-1">
                    <svg class="w-14 h-14 mx-auto mb-2 text-yellow-300 package-icon" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10 12.586l-7.293-7.293a1 1 0 011.414-1.414L10 9.758l5.879-5.879a1 1 0 111.414 1.414L10 12.586z"/>
                        <path d="M10 12.586l-7.293-7.293a1 1 0 011.414-1.414L10 9.758l5.879-5.879a1 1 0 111.414 1.414L10 12.586z" transform="translate(0 4)"/>
                    </svg>
                </div>
                
                <h1 class="compact-title font-extrabold tracking-wide slide-in-up">
                    Tracking Result
                </h1>
                <p class="compact-subtitle opacity-90 slide-in-up" style="animation-delay: 0.2s">
                    Real-time package location & status updates
                </p>
                
                @if (!isset($error))
                <div class="mt-4 slide-in-up" style="animation-delay: 0.4s">
                    <div class="inline-flex items-center gap-2 bg-white/20 backdrop-blur-sm rounded-full px-4 py-2">
                        <span class="text-xs font-semibold" >Tracking Code:</span>
                        <span class="font-mono text-sm font-bold text-yellow-300 glowing" style="background-color: white !important; color:black !important; padding:4px; border-radius:6px;">{{ $tracking->tracking_code }}</span>
                    </div>
                </div>
                @endif
            </div>
        </div>

        {{-- Content Section - NO GAP --}}
        <div class="full-width-content main-content">
            @if (isset($error))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-2 rounded-xl compact-text bounce-in shadow-lg">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    {{ $error }}
                </div>
            </div>
            @else
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
                {{-- Left Column: Tracking Details --}}
                <div class="lg:col-span-2">
                    <div class="rounded-xl shadow-lg compact-card backdrop-blur-lg bg-white/95 floating-card border border-gray-200 slide-in-up">
                        <h2 class="compact-heading font-bold text-center text-indigo-800 flex items-center justify-center gap-2">
                            <span class="status-indicator status-active"></span>
                            Live Package Tracking
                        </h2>
                        <p class="text-center text-gray-600 compact-text mb-4">We're tracking your package every step of the way!</p>

                        {{-- Details Table with Current Location --}}
                        <div class="overflow-hidden rounded-lg border border-gray-200 mb-4">
                            <table class="w-full compact-text font-semibold text-gray-800">
                                <tbody class="divide-y divide-gray-200">sender_name
                                    @php
                                        $details = [
                                              ['icon' => '👤', 'label' => 'From', 'value' => $tracking->shippingDetail->sender_name],
                                            ['icon' => '👤', 'label' => 'Name', 'value' => $tracking->shippingDetail->client_name],
                                            ['icon' => '📧', 'label' => 'Email', 'value' => $tracking->shippingDetail->client_email],
                                            ['icon' => '📞', 'label' => 'Phone', 'value' => $tracking->shippingDetail->client_phone],
                                            ['icon' => '🏠', 'label' => 'Address', 'value' => $tracking->shippingDetail->client_address],
                                        ];
                                    @endphp
                                    
                                    @foreach ($details as $index => $detail)
                                    <tr class="hover:bg-indigo-50 transition-colors duration-200 slide-in-up" style="animation-delay: {{ $index * 0.1 }}s">
                                        <td class="compact-table td w-1/3 text-indigo-700 font-bold">
                                            <div class="flex items-center gap-2">
                                                <span class="text-base">{{ $detail['icon'] }}</span>
                                                <span>{{ $detail['label'] }}</span>
                                            </div>
                                        </td>
                                        <td class="compact-table td font-medium break-words">{{ $detail['value'] }}</td>
                                    </tr>
                                    @endforeach

                                    {{-- Current Location Row with Blinking Icon --}}
                                    <tr class="hover:bg-indigo-50 transition-colors duration-200 slide-in-up bg-red-50" style="animation-delay: 0.4s">
                                        <td class="compact-table td w-1/3 text-indigo-700 font-bold">
                                            <div class="flex items-center gap-2">
                                                <svg class="location-icon-blink" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                </svg>
                                                <span>Current Location</span>
                                            </div>
                                        </td>
                                        <td class="compact-table td font-bold text-red-600 break-words">{{ $tracking->location_text }}</td>
                                    </tr>
                                    
                                    {{-- Items Section --}}
                                    <tr class="slide-in-up" style="animation-delay: 0.5s">
                                        <td class="compact-table td text-indigo-700 font-bold align-top">
                                            <div class="flex items-center gap-2">
                                                <span class="text-base">📦</span>
                                                <span>Items</span>
                                            </div>
                                        </td>
                                        <td class="compact-table td">
                                            <div class="space-y-2">
                                                @foreach ($tracking->shippingDetail->client_luggage_items ?? [] as $item)
                                                <div class="flex items-center justify-between bg-white border border-gray-200 rounded-lg p-2 hover:shadow-md transition-shadow duration-200">
                                                    <div class="flex items-center gap-2">
                                                        <div class="w-8 h-8 bg-indigo-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                                            <span class="text-indigo-600 text-sm">📦</span>
                                                        </div>
                                                        <div class="min-w-0">
                                                            <div class="font-bold text-gray-800 text-xs truncate">{{ $item['type'] }}</div>
                                                            <div class="text-xs text-gray-600">Qty: {{ $item['quantity'] }}</div>
                                                        </div>
                                                    </div>
                                                    <div class="text-right flex-shrink-0 ml-2">
                                                        <div class="font-bold text-indigo-600 text-sm">{{ $item['weight'] }} kg</div>
                                                        <div class="text-xs text-gray-500">Weight</div>
                                                    </div>
                                                </div>
                                                @endforeach
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                {{-- Right Column: Map and Timeline --}}
                <div class="space-y-4">
                    {{-- Map Section --}}
                    @if ($tracking->latitude && $tracking->longitude)
                    <div class="rounded-xl shadow-lg overflow-hidden floating-card slide-in-up" style="animation-delay: 0.5s">
                        <div class="p-3 bg-gradient-to-r from-indigo-600 to-purple-600 text-white">
                            <h3 class="text-sm font-bold flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                Live Location Map
                            </h3>
                        </div>
                        <div class="relative">
                            {{-- Location Popup --}}
                            <div class="location-popup">
                                <div class="popup-content">
                                    <span>📍</span>
                                    <span>{{ $tracking->location_text }}</span>
                                </div>
                            </div>

                            {{-- Google Maps Iframe with Blinking Effect --}}
                            <iframe 
                                id="mapFrame"
                                class="w-full h-64 border-0"
                                src="https://maps.google.com/maps?q={{ $tracking->latitude }},{{ $tracking->longitude }}&hl=en&z=15&output=embed"
                                allowfullscreen>
                            </iframe>
                            
                            {{-- Blinking Red Dot Overlay --}}
                            <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                                <div class="w-6 h-6 rounded-full bg-red-600 animate-ping"></div>
                                <div class="w-3 h-3 rounded-full bg-red-700 absolute"></div>
                            </div>

                            {{-- Zoom Controls --}}
                            <div class="absolute top-12 right-3 z-1000 flex flex-col gap-1.5">
                                <button id="zoom-in" class="bg-white p-1.5 rounded-lg shadow-lg hover:bg-gray-50 transition-colors">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                    </svg>
                                </button>
                                <button id="zoom-out" class="bg-white p-1.5 rounded-lg shadow-lg hover:bg-gray-50 transition-colors">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 12H6"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- Timeline Below Map --}}
                    <div class="bg-gradient-to-r from-indigo-50 to-purple-50 rounded-lg p-4 border border-indigo-100 slide-in-up" style="animation-delay: 0.7s">
                        <h3 class="text-base font-bold text-indigo-800 mb-4 flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Delivery Timeline
                        </h3>

                        @php
                            $timeline = [
                                ['status' => 'Received', 'active' => true],
                                ['status' => 'In Transit', 'active' => true],
                                ['status' => 'Out for Delivery', 'active' => true, 'blink' => true], 
                                ['status' => 'Delivered', 'active' => false],
                            ];
                        @endphp

                        <div class="timeline-container">
                            <div class="flex items-center justify-between relative">
                                @foreach ($timeline as $index => $event)
                                    <div class="flex flex-col items-center flex-1 relative z-10">
                                        <div class="w-6 h-6 flex items-center justify-center relative mb-2">
                                            <div class="timeline-dot rounded-full {{ $event['active'] ? 'bg-green-500 text-green-500' : 'bg-gray-300 text-gray-300' }} {{ isset($event['blink']) && $event['blink'] ? 'animate-ping' : '' }}"></div>
                                            @if(isset($event['blink']) && $event['blink'])
                                                <div class="w-2 h-2 rounded-full bg-green-700 absolute"></div>
                                            @endif
                                        </div>
                                        <div class="text-center">
                                            <div class="font-semibold text-xs {{ $event['active'] ? 'text-green-600' : 'text-gray-600' }}">
                                                {{ $event['status'] }}
                                            </div>
                                        </div>
                                    </div>
                                    @if ($index < count($timeline) - 1)
                                        <div class="absolute top-3 left-0 right-0 h-0.5 {{ $timeline[$index]['active'] && $timeline[$index + 1]['active'] ? 'bg-green-400' : 'bg-gray-300' }} z-0" style="margin: 0 12.5%;"></div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @else
                    <div class="rounded-xl shadow-lg p-4 bg-yellow-50 border border-yellow-200 text-center slide-in-up">
                        <svg class="w-10 h-10 text-yellow-500 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                        </svg>
                        <h3 class="text-sm font-bold text-yellow-700 mb-1">Location Pending</h3>
                        <p class="text-xs text-yellow-600">GPS coordinates available once package moves</p>
                    </div>
                    @endif
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

{{-- Google Maps Zoom Script --}}
@if ($tracking->latitude && $tracking->longitude)
<script>
document.addEventListener('DOMContentLoaded', function() {
    const mapFrame = document.getElementById('mapFrame');
    let currentZoom = 15;

    document.getElementById('zoom-in').addEventListener('click', function() {
        currentZoom = Math.min(currentZoom + 1, 20);
        updateMapSrc();
    });

    document.getElementById('zoom-out').addEventListener('click', function() {
        currentZoom = Math.max(currentZoom - 1, 1);
        updateMapSrc();
    });

    function updateMapSrc() {
        const src = `https://maps.google.com/maps?q={{ $tracking->latitude }},{{ $tracking->longitude }}&hl=en&z=${currentZoom}&output=embed`;
        mapFrame.src = src;
    }

    // Auto-hide popup after 5 seconds
    const popup = document.querySelector('.location-popup');
    if (popup) {
        setTimeout(() => {
            popup.style.opacity = '0';
            popup.style.transform = 'translateX(-50%) translateY(-10px)';
            setTimeout(() => {
                popup.style.display = 'none';
            }, 500);
        }, 5000);
    }
});

// Keep the existing animations and interactions
const cards = document.querySelectorAll('.floating-card');
cards.forEach((card, index) => {
    card.style.animationDelay = (index * 0.2) + 's';
});

const tableRows = document.querySelectorAll('tbody tr');
tableRows.forEach(row => {
    row.addEventListener('mouseenter', function() {
        this.style.transform = 'translateX(5px)';
        this.style.transition = 'transform 0.2s ease';
    });
    row.addEventListener('mouseleave', function() {
        this.style.transform = 'translateX(0)';
    });
});

const statusIndicator = document.querySelector('.status-indicator');
if (statusIndicator) {
    setInterval(() => {
        statusIndicator.style.animation = 'none';
        setTimeout(() => {
            statusIndicator.style.animation = 'pulse 2s infinite';
        }, 10);
    }, 2000);
}
</script>
@endif

{{-- Loading Animation --}}
<div id="global-loader" class="fixed inset-0 bg-white z-50 flex items-center justify-center transition-opacity duration-500">
    <div class="text-center">
        <div class="w-12 h-12 border-4 border-indigo-600 border-t-transparent rounded-full animate-spin mx-auto mb-3"></div>
        <div class="text-indigo-600 text-sm font-semibold">Loading Tracking Information...</div>
    </div>
</div>

<script>
    window.addEventListener('load', function() {
        setTimeout(() => {
            document.getElementById('global-loader').style.opacity = '0';
            setTimeout(() => {
                document.getElementById('global-loader').style.display = 'none';
            }, 500);
        }, 1000);
    });
</script>
@endsection