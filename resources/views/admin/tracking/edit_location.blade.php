@extends('layout.admin')

@section('content')
<div class="w-full px-4 sm:px-6 lg:px-8 py-6" style="background:#f3f4f6;">
    <div class="max-w-5xl mx-auto bg-[#f3f4f6] rounded-lg shadow-lg p-6">

        {{-- Header --}}
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-gray-800 mb-2">Update Package Location</h2>
            <p class="text-gray-600">
                Tracking: <strong>{{ $tracking->tracking_code }}</strong> | 
                Client: <strong>{{ $tracking->shippingDetail->client_name }}</strong>
            </p>
        </div>

       

        {{-- Flash Messages --}}
@if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
        {{ session('success') }}
    </div>
@endif

@if(session('warning'))
    <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded mb-4">
        {{ session('warning') }}
    </div>
@endif


        {{-- Form (id added) --}}
        <form id="updateLocationForm" method="POST" action="{{ route('trackings.updateLocation', $tracking->id) }}" style="margin-bottom: 9rem;">
            @csrf

            {{-- Search --}}
            <div class="mb-4 bg-yellow-50 border-2 border-yellow-400 rounded-lg p-4">
                <label class="block text-gray-800 font-bold mb-2">🔍 Search Location</label>
                <p class="text-sm text-gray-600 mb-3">Type a location and press Enter or click Search</p>
                <div class="flex flex-col sm:flex-row gap-2">
                    <input 
                        type="text" 
                        id="search" 
                        placeholder="Example: Lagos Nigeria, New York USA, London UK"
                        class="flex-1 px-4 py-3 border-2 border-gray-400 rounded-lg text-lg"
                    >
                    <button 
                        type="button" 
                        id="searchBtn"
                        class="bg-blue-600 text-white px-8 py-3 rounded-lg font-bold hover:bg-blue-700"
                    >
                        Search
                    </button>
                </div>
                <div id="status" class="mt-2 text-sm font-semibold"></div>
            </div>

            {{-- Results --}}
            <div id="results" class="mb-4 hidden">
                <div class="bg-white border-2 border-blue-500 rounded-lg max-h-80 overflow-y-auto"></div>
            </div>

            {{-- Selected Position --}}
            <div class="mb-1 bg-white border-2 text-sm border-green-500 rounded-lg p-4">
                <h3 class="font-bold text-lg mb-2">📍 Selected Position</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                    <div>
                        <span class="text-sm text-gray-600">Latitude:</span>
                        <div id="showLat" class="text-sm font-mono font-bold text-green-700">
                            {{ $tracking->latitude ?? 'Not set' }}
                        </div>
                    </div>
                    <div>
                        <span class="text-sm text-gray-600">Longitude:</span>
                        <div id="showLng" class="text-sm font-mono font-bold text-green-700">
                            {{ $tracking->longitude ?? 'Not set' }}
                        </div>
                    </div>
                </div>
            </div>

            {{-- Map --}}
            <div class="mb-4">
                <label class="block text-gray-800 font-bold mb-2">🗺️ Map Preview</label>
                <div class="relative">
                    <iframe 
                        id="mapFrame"
                        class="w-full h-64 sm:h-96 border-2 border-gray-300 rounded-lg"
                        src="https://maps.google.com/maps?q={{ $tracking->latitude ?? 6.5244 }},{{ $tracking->longitude ?? 3.3792 }}&hl=en&z=14&output=embed"
                        allowfullscreen>
                    </iframe>
                    <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                        <div class="w-6 h-6 rounded-full bg-red-600 animate-ping"></div>
                        <div class="w-3 h-3 rounded-full bg-red-700 absolute"></div>
                    </div>
                </div>
            </div>

            {{-- Address --}}
            <div class="mb-4">
                <label class="block text-gray-800 font-bold mb-2">Address</label>
                <textarea 
                    name="location_text" 
                    id="address" 
                    rows="3"
                    class="w-full px-4 py-3 border-2 border-gray-400 rounded-lg text-lg bg-white"
                    required readonly
                >{{ $tracking->location_text }}</textarea>
            </div>

            {{-- Lat / Lng Inputs --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
                <div>
                    <label class="block text-gray-800 font-bold mb-2">Latitude</label>
                    <input 
                        type="text" 
                        name="latitude" 
                        id="lat" 
                        value="{{ $tracking->latitude }}"
                        class="w-full px-4 py-3 border-2 border-gray-400 rounded-lg bg-gray-100 font-mono text-lg"
                        required readonly
                    >
                </div>
                <div>
                    <label class="block text-gray-800 font-bold mb-2">Longitude</label>
                    <input 
                        type="text" 
                        name="longitude" 
                        id="lng" 
                        value="{{ $tracking->longitude }}"
                        class="w-full px-4 py-3 border-2 border-gray-400 rounded-lg bg-gray-100 font-mono text-lg"
                        required readonly
                    >
                </div>
            </div>

            {{-- Submit (id saveBtn) --}}
            <button 
                type="submit" 
                id="saveBtn"
                class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-4 text-xl rounded-lg"
            >
                💾 Save Location
            </button>

        </form>
    </div>
</div>

{{-- Scripts --}}
<script>
let resultsData = [];

document.getElementById('searchBtn').onclick = search;
document.getElementById('search').onkeypress = function(e) {
    if (e.key === 'Enter') { e.preventDefault(); search(); }
};

function search() {
    let q = document.getElementById('search').value.trim();
    let status = document.getElementById('status');
    let results = document.getElementById('results');

    if (!q) { alert('Please type a location'); return; }

    status.textContent = 'Searching...';
    status.style.color = 'blue';
    results.classList.add('hidden');

    fetch('https://nominatim.openstreetmap.org/search?format=json&q=' + encodeURIComponent(q) + '&limit=20')
        .then(r => r.json())
        .then(data => {
            if (!data || data.length === 0) {
                status.textContent = 'No results found. Try different keywords.';
                status.style.color = 'red';
                return;
            }

            status.textContent = 'Found ' + data.length + ' results. Click one to select:';
            status.style.color = 'green';
            resultsData = data;

            let html = '';
            data.forEach((item, i) => {
                html += `<div onclick="pick(${i})" class="p-4 border-b border-gray-200 cursor-pointer hover:bg-blue-50">
                            <div class="font-bold mb-1">${item.display_name}</div>
                            <div class="text-sm text-gray-600">${item.type} • ${item.lat}, ${item.lon}</div>
                         </div>`;
            });

            results.querySelector('div').innerHTML = html;
            results.classList.remove('hidden');
        })
        .catch(e => {
            status.textContent = 'Search failed: ' + e.message;
            status.style.color = 'red';
        });
}

function pick(index) {
    let item = resultsData[index];
    let lat = parseFloat(item.lat).toFixed(6);
    let lng = parseFloat(item.lon).toFixed(6);

    document.getElementById('lat').value = lat;
    document.getElementById('lng').value = lng;
    document.getElementById('showLat').textContent = lat;
    document.getElementById('showLng').textContent = lng;
    document.getElementById('address').value = item.display_name;

    document.getElementById('mapFrame').src = `https://maps.google.com/maps?q=${lat},${lng}&hl=en&z=15&output=embed`;

    document.getElementById('results').classList.add('hidden');
    document.getElementById('search').value = '';
    document.getElementById('status').textContent = '✓ Location selected: ' + item.display_name;
    document.getElementById('status').style.color = 'green';
}
</script>





<script>
    // Prevent double submit and show "⏳ Updating..." + ash bg
    document.getElementById('updateLocationForm').addEventListener('submit', function(e) {
        const btn = document.getElementById('saveBtn');
        if (btn.disabled) {
            e.preventDefault();
            return;
        }
        btn.disabled = true;
        btn.classList.add('opacity-60', 'cursor-not-allowed');
        btn.dataset.origText = btn.innerHTML;
        btn.innerHTML = '⏳ Updating location...';
        
        // Force ash background + dark text
        btn.setAttribute(
            "style",
            "background-color:#e5e7eb !important; color:#111 !important;"
        );
    });
</script>

@endsection
