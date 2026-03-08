@extends('layout.admin')

@section('content')
<style>
/* keep page width fixed to screen */
.table-scroll-wrapper {
    max-width: 100vw;          /* ✅ never wider than the screen */
    overflow-x: auto;          /* ✅ internal horizontal scroll */
    overflow-y: hidden;
    border: 1px solid #e5e7eb;
    border-radius: 0.5rem;
    background: #fff;
    -webkit-overflow-scrolling: touch;
}

/* allow table to be as wide as it needs */
.track-table {
    width: auto;               /* ✅ remove 100% so it can expand */
    min-width: 700px;          /* adjust if you need more room */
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
</style>

<div class="max-w-5xl mx-auto mt-10 p-6 bg-white rounded-lg shadow-lg">
    <h2 class="text-2xl font-semibold mb-6 text-gray-800">All Tracking Codes</h2>

    @if (session('success'))
        <div class="mb-4 p-4 text-green-800 bg-green-100 border border-green-300 rounded">
            {{ session('success') }}
        </div>
    @endif

    <div class="table-scroll-wrapper">
        <table class="track-table">
            <thead>
                <tr>
                    <th>N/A</th>
                    <th>Tracking Code</th>
                    <th>Sender Name</th>
                    <th>Client Name</th>
                    <th>Client Email</th>
                    <th>Created</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            @forelse($trackings as $tracking)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td class="font-mono relative">
                        <span id="tracking-code-{{ $tracking->id }}">{{ $tracking->tracking_code }}</span>
                        <button onclick="copyToClipboard('{{ $tracking->id }}')" class="ml-2 text-blue-600 hover:text-blue-800" title="Copy">📋</button>
                        <span id="copied-msg-{{ $tracking->id }}"
                              class="absolute -top-5 left-0 bg-green-100 text-green-700 text-xs px-2 py-1 rounded shadow hidden">
                              Copied!
                        </span>
                    </td>
                     <td>{{ $tracking->shippingDetail->sender_name }}</td>
                    <td>{{ $tracking->shippingDetail->client_name }}</td>
                    <td>{{ $tracking->shippingDetail->client_email }}</td>
                    <td>{{ $tracking->created_at->diffForHumans() }}</td>
                    <td class="space-x-3">

<a href="{{ route('trackings.editLocation', $tracking->id) }}"
class="text-indigo-600 hover:text-indigo-800 font-semibold">
Edit Location
</a>

<a href="{{ route('trackings.sendMessageForm', $tracking->id) }}"
class="text-green-600 hover:text-green-800 font-semibold">
Send Message
</a>

</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="p-4 text-center text-gray-600">No tracking codes found.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

<script>
function copyToClipboard(id) {
    const codeElement = document.getElementById('tracking-code-' + id);
    const copiedMsg   = document.getElementById('copied-msg-' + id);

    navigator.clipboard.writeText(codeElement.innerText).then(() => {
        copiedMsg.classList.remove('hidden');
        setTimeout(() => copiedMsg.classList.add('hidden'), 1000);
    });
}
</script>
