@extends('layout.app')
@section('content')
<!-- Page Banner -->
<div class="page-banner-wrap text-center bg-cover" style="background-image: url('/assets/img/page-banner.jpg'); padding: 80px 0; background-position: center;">
    <div class="container text-white">
        <h1 class="text-4xl font-bold mb-2">Live Tracking</h1>
        <nav aria-label="breadcrumb">
        </nav>
    </div>
</div>

<!-- Tracking Section -->
<div class="container py-5">
    <div class="bg-white p-4 rounded shadow-sm">
        <h2 class="mb-4" style="font-size: 24px; font-weight: bold;">Tracking Details</h2>

        
        <form onsubmit="event.preventDefault(); 
    const code = document.getElementById('tracking-code').value.trim();
    if (code) {
        window.location.href = '/track/' + encodeURIComponent(code);
    } else {
        alert('Please enter a tracking code.');
    }">
    
    <input type="text" id="tracking-code" placeholder="Enter Tracking Code" required 
           class="p-2 border rounded w-72">
    
    <button type="submit" class=" theme-btn text-white px-4 py-2 rounded">
        Track
    </button>
</form>

       


        <div id="map" style="height: 400px; width: 100%; margin-top: 20px; border: 1px solid #ccc; border-radius: 4px;"></div>
        <div id="info" style="margin-top: 15px; font-weight: bold;"></div>
    </div>
</div>

<!-- Leaflet Styles and Script -->
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<script>
    const map = L.map('map').setView([0, 0], 2);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    let marker = null;
    let trackingCode = null;
    let intervalId = null;

    function updateLocation() {
        fetch(`/track/${trackingCode}`)
            .then(res => res.text())
            .then(html => {
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                const info = doc.querySelector('#info');

                document.getElementById('info').innerHTML = info?.innerHTML || '';

                const lat = parseFloat(info?.dataset.lat || 0);
                const lng = parseFloat(info?.dataset.lng || 0);

                if (!isNaN(lat) && !isNaN(lng) && lat !== 0 && lng !== 0) {
                    if (marker) {
                        marker.setLatLng([lat, lng]);
                    } else {
                        marker = L.marker([lat, lng]).addTo(map);
                    }
                    map.setView([lat, lng], 15);
                } else {
                    if (marker) {
                        map.removeLayer(marker);
                        marker = null;
                    }
                    map.setView([0, 0], 2);
                }
            })
            .catch(() => {
                document.getElementById('info').innerHTML = `
                    <div style="color: #dc2626; background-color: #fee2e2; padding: 10px; border-radius: 5px;">
                        ❌ <strong>Error:</strong> Could not fetch location.
                    </div>`;
                if (marker) {
                    map.removeLayer(marker);
                    marker = null;
                }
                map.setView([0, 0], 2);
            });
    }

    document.getElementById('tracking-form').addEventListener('submit', e => {
        e.preventDefault();
        trackingCode = document.getElementById('tracking-code').value.trim();
        if (!trackingCode) return;
        updateLocation();
        if (intervalId) clearInterval(intervalId);
        intervalId = setInterval(updateLocation, 5000);
    });
</script>
@endsection

