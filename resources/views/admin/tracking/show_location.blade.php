@extends('layout.admin')

@section('content')
<style>
/* Scrollable wrapper keeps table within screen width */
.table-scroll-wrapper {
    max-width: 100vw;         
    overflow-x: auto;         
    overflow-y: hidden;
    border: 1px solid #e5e7eb;
    border-radius: 0.5rem;
    background: #fff;
    -webkit-overflow-scrolling: touch;
}

/* Table styling */
.track-table {
    width: auto;              
    min-width: 700px;         
    border-collapse: collapse;
}

.track-table thead th {
    background: #4f46e5;
    color: #fff;
    padding: 1rem 1.5rem;
    font-weight: 600;
    white-space: nowrap;
}

.track-table td {
    padding: 1rem 1.5rem;
    border-top: 1px solid #f1f5f9;
    white-space: nowrap;
}

.track-table tbody tr:hover {
    background: #f9fafb;
}

.copy-msg {
    position: absolute;
  
    left: 0;
    background: #d1fae5;
    color: #065f46;
    font-size: 0.75rem;
    padding: 0.25rem 0.5rem;
    border-radius: 0.25rem;
    box-shadow: 0 2px 3px rgba(0,0,0,0.1);
    display: none;
}
</style>

<div class="max-w-5xl mx-auto mt-10 p-6 bg-white rounded-xl shadow-lg">
    <h2 class="text-2xl font-semibold mb-6 text-gray-800">All User Locations</h2>

    @if (session('success'))
        <div class="mb-4 p-4 text-green-800 bg-green-100 border border-green-300 rounded">
            {{ session('success') }}
        </div>
    @endif

    <div class="table-scroll-wrapper">
        <table class="track-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Client Name</th>
                    <th>Tracking Code</th>
                    <th>Location</th>
                    <th>Map Preview</th>
                </tr>
            </thead>
            <tbody>
            @forelse($trackings as $tracking)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $tracking->shippingDetail->client_name ?? 'N/A' }}</td>
                    <td class="font-mono relative">
                        <span id="tracking-code-{{ $tracking->id }}">{{ $tracking->tracking_code }}</span>
                        <button onclick="copyToClipboard('{{ $tracking->id }}')" class="ml-2 text-blue-600 hover:text-blue-800" title="Copy">📋</button>
                        <span id="copied-msg-{{ $tracking->id }}" class="copy-msg">Copied!</span>
                    </td>
                    <td>{{ $tracking->location_text ?? 'N/A' }}</td>
                    <td>
                        @if ($tracking->latitude && $tracking->longitude)
                            <iframe
                                width="200"
                                height="150"
                                class="rounded-md shadow"
                                frameborder="0"
                                style="border:0"
                                src="https://maps.google.com/maps?q={{ $tracking->latitude }},{{ $tracking->longitude }}&hl=en&z=14&output=embed"
                                allowfullscreen>
                            </iframe>
                        @else
                            <span class="text-gray-500">No coordinates</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="p-4 text-center text-gray-600">No tracking codes found.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
function copyToClipboard(id) {
    const codeElement = document.getElementById('tracking-code-' + id);
    const copiedMsg   = document.getElementById('copied-msg-' + id);

    navigator.clipboard.writeText(codeElement.innerText).then(() => {
        copiedMsg.style.display = 'inline-block';
        setTimeout(() => copiedMsg.style.display = 'none', 1000);
    });
}
</script>
@endsection
