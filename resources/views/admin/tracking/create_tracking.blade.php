@extends('layout.admin')

@section('content')
<style>
/* ✅ Wrapper keeps table inside screen */
.table-wrapper {
    max-width: 100vw;
    overflow-x: auto;
    overflow-y: hidden;
    border: 2px solid #e5e7eb;
    border-radius: 12px;
    background: white;
    padding-bottom: 0.5rem;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
}

/* ✅ Table styling */
.scroll-table {
    min-width: 800px;
    border-collapse: collapse;
    width: auto;
}

/* ✅ Sticky header */
.scroll-table thead th {
    position: sticky;
    top: 0;
    background: linear-gradient(135deg, #4f46e5, #6366f1);
    color: white;
    font-weight: 600;
    padding: 1rem 1.25rem;
    border-bottom: 2px solid #3730a3;
    white-space: nowrap;
    z-index: 10;
}

/* ✅ Table cells */
.scroll-table td {
    padding: 0.9rem 1.25rem;
    border-bottom: 1px solid #f1f5f9;
    white-space: nowrap;
    vertical-align: middle;
}

/* ✅ Hover effect */
.scroll-table tbody tr:hover {
    background: #f0f9ff;
}

/* ✅ Buttons */
.action-btn {
    background: linear-gradient(135deg, #4f46e5, #6366f1);
    color: white;
    padding: 0.5rem 1rem;
    font-size: 0.85rem;
    font-weight: 500;
    border-radius: 8px;
    transition: all 0.2s ease-in-out;
    display: inline-block;
}
.action-btn:hover {
    background: linear-gradient(135deg, #4338ca, #4f46e5);
    transform: translateY(-1px);
}
.top-btn {
    background: linear-gradient(135deg, #10b981, #059669);
    color: white;
    padding: 0.6rem 1.2rem;
    font-weight: 600;
    border-radius: 10px;
    transition: all 0.2s ease-in-out;
    box-shadow: 0 2px 6px rgba(16, 185, 129, 0.2);
}
.top-btn:hover {
    background: linear-gradient(135deg, #059669, #047857);
    transform: translateY(-1px);
}
</style>

<div class="max-w-full mx-auto mt-10 p-6 bg-white rounded-xl shadow-lg">
    <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-3 mb-6">
        <h2 class="text-2xl font-bold text-gray-900">Create Tracking Code</h2>
        <a href="{{ route('trackings.index') }}" class="top-btn text-center">
            + Add Location to Tracking Code
        </a>
    </div>

    {{-- ✅ Alerts --}}
    @if (session('message'))
        <div class="bg-green-100 text-green-800 border border-green-200 p-4 rounded-lg mb-6">
            {{ session('message') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="bg-red-100 text-red-800 p-4 rounded-lg mb-6">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('error'))
        <div class="bg-yellow-100 text-yellow-800 border border-yellow-200 p-4 rounded-lg mb-6">
            {{ session('error') }}
        </div>
    @endif

    @if (session('success'))
        <div class="bg-green-100 text-green-800 border border-green-200 p-4 rounded-lg mb-6">
            {{ session('success') }}
        </div>
    @endif

    {{-- ✅ Responsive Table --}}
    <div class="table-wrapper">
        <table class="scroll-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Sender Name</th>
                    <th>Client Name</th>
                    <th>Email</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($shippingDetails as $shippingDetail)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $shippingDetail->sender_name }}</td>
                    <td>{{ $shippingDetail->client_name }}</td>
                    <td>{{ $shippingDetail->client_email }}</td>
                    <td class="text-center">
                        <form action="{{ route('trackings.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="shipping_detail_id" value="{{ $shippingDetail->id }}">
                            <button type="submit" class="action-btn">
                                Create Tracking Code
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
