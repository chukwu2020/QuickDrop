@extends('layout.admin')

@section('content')
<div class="max-w-3xl mx-auto mt-8 p-8 bg-white rounded-xl shadow-lg">
    @if(session('message'))
    <div class="bg-green-100 text-green-800 border border-green-200 p-4 rounded-lg mb-6">
        {{ session('message') }}
    </div>
    @endif
    
    @if(session('warning'))
    <div class="bg-yellow-100 text-yellow-800 border border-yellow-200 p-4 rounded-lg mb-6">
        {{ session('warning') }}
    </div>
    @endif

    @if ($errors->any())
    <div class="bg-red-100 text-red-700 p-4 mb-4 rounded">
        <ul class="list-disc pl-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <h2 class="text-3xl font-semibold text-indigo-600 mb-6">Add New User</h2>

    <div class="mb-6 p-4 bg-blue-50 rounded-lg border border-blue-200">
        <h3 class="text-lg font-semibold text-blue-800 mb-2">Create Shipment Details for Your Client</h3>
        <p class="text-blue-600 text-sm">An email notification will be sent to the client once the shipment is created.</p>
    </div>

    <form id="createUserForm" action="{{ route('admin.users.store') }}" method="POST" style="margin-bottom: 9rem;">
        @csrf
<div class="mb-6">
    <label class="block text-sm font-medium text-gray-700">Sender Name</label>
    <input type="text" name="sender_name" required 
        class="mt-1 block w-full border px-4 py-3 rounded-lg shadow-sm 
               focus:ring-indigo-500 focus:border-indigo-500"/>
</div>

        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700">Client Name</label>
            <input type="text" name="client_name" required class="mt-1 block w-full border px-4 py-3 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500"/>
        </div>

        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700">Email</label>
            <input type="email" name="client_email" required class="mt-1 block w-full border px-4 py-3 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500"/>
        </div>

        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700">Phone</label>
            <input type="text" name="client_phone" required class="mt-1 block w-full border px-4 py-3 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500"/>
        </div>

        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700">House Address</label>
            <textarea name="client_address" rows="3" required class="mt-1 block w-full border px-4 py-3 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500"></textarea>
        </div>

        <div class="mb-6">
    <label class="block text-sm font-medium text-gray-700">Shipment Origin</label>
    <input type="text" name="origin" required class="mt-1 block w-full border px-4 py-3 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500"/>
</div>

<div class="mb-6">
    <label class="block text-sm font-medium text-gray-700">Agent Name</label>
    <input type="text" name="agent_name" required class="mt-1 block w-full border px-4 py-3 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500"/>
</div>

<div class="mb-6">
    <label class="block text-sm font-medium text-gray-700">Agent WhatsApp</label>
    <input type="text" name="agent_whatsapp" required class="mt-1 block w-full border px-4 py-3 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500"/>
</div>

        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700">Luggage Items</label>
            <div id="luggage-items">
                <!-- One set initially -->
                <div class="item grid grid-cols-3 gap-4 mb-4">
                    <input type="text" placeholder="Item Type" name="luggage_items[0][type]" required class="border px-4 py-2 rounded-lg w-full"/>
                    <input type="number" placeholder="Quantity" name="luggage_items[0][quantity]" required class="border px-4 py-2 rounded-lg w-full"/>
                    <input type="number" step="0.1" name="luggage_items[0][weight]" placeholder="Weight (optional)" class="border px-4 py-2 rounded-lg w-full"/>
                    <div class="col-span-3 text-right">
                        <button type="button" class="text-red-600 hover:underline text-sm remove-btn">Remove Item</button>
                    </div>
                </div>
            </div>

            <button type="button" onclick="addLuggageItem()" class="mt-4 bg-green-500 text-white px-6 py-2 rounded-lg hover:bg-green-600 focus:outline-none">
                + Add More Item
            </button>
        </div>

        <button 
            id="submitBtn"
            type="submit" 
            class="mt-6 bg-indigo-600 text-white px-8 py-3 rounded-lg hover:bg-indigo-700 focus:outline-none flex items-center justify-center gap-2"
        >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
            </svg>
            Create User & Send Email
        </button>
    </form>
</div>

<script>
    let itemIndex = 1;

    function addLuggageItem() {
        const container = document.getElementById('luggage-items');
        const html = `
            <div class="item grid grid-cols-3 gap-4 mb-4">
                <input type="text" placeholder="Item Type" name="luggage_items[${itemIndex}][type]" required class="border px-4 py-2 rounded-lg w-full"/>
                <input type="number" placeholder="Quantity" name="luggage_items[${itemIndex}][quantity]" required class="border px-4 py-2 rounded-lg w-full"/>
                <input type="number" step="0.1" name="luggage_items[${itemIndex}][weight]" placeholder="Weight (optional)" class="border px-4 py-2 rounded-lg w-full"/>
                <div class="col-span-3 text-right">
                    <button type="button" class="text-red-600 hover:underline text-sm remove-btn">Remove Item</button>
                </div>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', html);
        itemIndex++;
    }

    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-btn')) {
            e.target.closest('.item').remove();
        }
    });

    // ✅ Prevent double submit
    document.getElementById('createUserForm').addEventListener('submit', function(e) {
        const btn = document.getElementById('submitBtn');

        if (btn.disabled) {
            e.preventDefault(); // already disabled, block second submit
            return false;
        }

        btn.disabled = true;
        btn.classList.remove('bg-indigo-600', 'hover:bg-indigo-700');
        btn.classList.add('bg-gray-400', 'cursor-not-allowed');
        btn.innerHTML = " Creating... please hold on";
    });
</script>
@endsection
