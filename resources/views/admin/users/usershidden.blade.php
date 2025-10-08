@extends('layout.admin')

@section('content')
<style>
/* ✅ Container stays inside screen */
.table-wrapper {
    max-width: 100%;        /* never bigger than screen */
    overflow-x: auto;       /* horizontal scroll ONLY inside */
     max-width: 100vw;        /* ✅ limit to screen width */
    overflow-x: auto; 
    overflow-y: hidden;
    border: 2px solid #e5e7eb;
    border-radius: 8px;
    background: white;
    padding-bottom: 0.5rem;  /* small padding for scroll bar */
}

/* ✅ Table can be wider than wrapper */
.scroll-table {
    min-width: 900px;      /* force natural wide size */
    border-collapse: collapse;
     width: auto;    
    
    
}

/* ✅ Sticky header stays visible while scrolling */
.scroll-table thead th {
    position: sticky;
    top: 0;
    background: linear-gradient(135deg, #4f46e5, #6366f1);
    color: white;
    font-weight: 600;
    padding: 1rem 1.5rem;
    border-bottom: 2px solid #3730a3;
    white-space: nowrap;
    z-index: 10;
}

/* Table cells */
.scroll-table td {
    padding: 1rem 1.5rem;
    border-bottom: 1px solid #f1f5f9;
    white-space: nowrap;
    vertical-align: top;
}

/* Hover effect */
.scroll-table tbody tr:hover {
    background: #f0f9ff;
}
</style>

<div class="max-w-full mx-auto mt-10 p-4 bg-white rounded-xl shadow-lg">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-2xl font-bold text-gray-900">User & Shipment Details</h2>
        <div class="bg-indigo-50 text-indigo-700 px-3 py-1 rounded-full text-sm font-medium">
            Total: {{ count($shippingDetails) }} records
        </div>
    </div>

    <div class="table-wrapper">
        <table class="scroll-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Location</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th>Luggage Items</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            @foreach($shippingDetails as $shippingDetail)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $shippingDetail->client_name }}</td>
                    <td>{{ $shippingDetail->client_email }}</td>
                    <td>{{ $shippingDetail->tracking->location_text ?? 'N/A' }}</td>
                    <td>{{ $shippingDetail->client_phone }}</td>
                    <td>{{ $shippingDetail->client_address }}</td>
                    <td>
                        @if(is_array($shippingDetail->client_luggage_items))
                            @foreach($shippingDetail->client_luggage_items as $item)
                                <div class="mb-1 border p-1 rounded">
                                    <strong>Type:</strong> {{ $item['type'] ?? 'N/A' }} |
                                    <strong>Qty:</strong> {{ $item['quantity'] ?? 'N/A' }} |
                                    <strong>Weight:</strong> {{ $item['weight'] ?? 'N/A' }}
                                </div>
                            @endforeach
                        @else
                            <span class="text-gray-400 italic">No luggage items</span>
                        @endif
                    </td>
                    <td>
                        <form action="{{ route('shippingDetails.destroy', $shippingDetail->id) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                            @csrf @method('DELETE')
                            <button class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
