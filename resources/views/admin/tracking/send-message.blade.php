@extends('layout.admin')

@section('content')

<div class="max-w-4xl mx-auto">
    <!-- Header Section -->
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-800">📬 Compose Message</h1>
        <p class="text-gray-600 mt-1">Send an update to customer about their luggage shipment</p>
    </div>

    <!-- Main Card -->
    <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-100">
        <!-- Customer Info Banner -->
        <div class="bg-gradient-to-r from-blue-600 to-indigo-700 px-6 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="bg-white/20 p-2 rounded-lg">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-white/80 text-sm">Sending message to:</p>
                        <p class="text-white font-semibold text-lg">{{ $tracking->shippingDetail->client_name }}</p>
                    </div>
                </div>
                <div class="bg-white/10 px-4 py-2 rounded-lg">
                    <span class="text-white/80 text-sm">Tracking #</span>
                    <span class="text-white font-mono font-bold ml-2">{{ $tracking->tracking_code }}</span>
                </div>
            </div>
        </div>

        @if(session('success'))
        <div class="mx-6 mt-6">
            <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-r-lg flex items-center">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                {{ session('success') }}
            </div>
        </div>
        @endif

        <form method="POST" action="{{ route('trackings.sendMessage', $tracking->id) }}" id="sendMessageForm" class="p-6">
            @csrf

            <!-- Subject Field -->
            <div class="mb-6">
                <label class="block text-gray-700 font-semibold mb-2">
                    📌 Subject Line
                    <span class="text-red-500 ml-1">*</span>
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <input type="text" 
                           name="subject" 
                           class="w-full border border-gray-300 rounded-lg py-3 pl-10 pr-3 bg-gray-50 text-gray-700 cursor-not-allowed focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" 
                          value="Important Update Regarding Your Luggage Tracking ({{ $tracking->tracking_code }})" 
                           readonly
                           required>
                </div>
                <p class="text-xs text-gray-500 mt-1">Subject is pre-filled and cannot be changed</p>
            </div>

            <!-- Message Field -->
            <div class="mb-6">
                <label class="block text-gray-700 font-semibold mb-2">
                    💬 Message Content
                    <span class="text-red-500 ml-1">*</span>
                </label>
                <div class="relative">
                    <textarea name="message" 
                              rows="10" 
                              class="w-full border border-gray-300 rounded-lg p-4 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-y"
                              placeholder="Type your message here... Be clear and professional in your communication."
                              required></textarea>
                </div>
                <p class="text-xs text-gray-500 mt-1">Maximum 5000 characters</p>
            </div>

            <!-- Customer Info Preview (Optional) -->
            <div class="mb-6 bg-blue-50 rounded-lg p-4 border border-blue-100">
                <h3 class="text-sm font-semibold text-blue-800 mb-2 flex items-center">
                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                    </svg>
                    Quick Info
                </h3>
                <div class="grid grid-cols-2 gap-3 text-sm">
                    <div>
                        <span class="text-blue-600">Recipient:</span>
                        <span class="text-gray-700 ml-1">{{ $tracking->shippingDetail->client_name }}</span>
                    </div>
                    <div>
                        <span class="text-blue-600">Phone:</span>
                        <span class="text-gray-700 ml-1">{{ $tracking->shippingDetail->client_phone }}</span>
                    </div>
                    <div class="col-span-2">
                        <span class="text-blue-600">Destination:</span>
                        <span class="text-gray-700 ml-1">{{ $tracking->shippingDetail->client_address }}</span>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center justify-end space-x-4 pt-4 border-t border-gray-200">
                <a href="{{ route('trackings.index') }}" 
                   class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 font-medium hover:bg-gray-50 transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-gray-400">
                    Cancel
                </a>
                <button type="submit" 
                        id="submitBtn" 
                        class="bg-gradient-to-r from-blue-600 to-indigo-700 text-white px-8 py-3 rounded-lg font-semibold hover:from-blue-700 hover:to-indigo-800 transition-all duration-200 transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 shadow-md flex items-center">
                    <span id="buttonText" class="flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                        </svg>
                        Send Email
                    </span>
                    <span id="loadingSpinner" style="display: none;" class="flex items-center">
                        <svg class="animate-spin -ml-1 mr-2 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Sending...
                    </span>
                </button>
            </div>
        </form>
    </div>

    <!-- Help Tip -->
    <div class="mt-4 text-center">
        <p class="text-sm text-gray-500">
            💡 Tip: Be clear and specific in your message. Include important details about the luggage shipment.
        </p>
    </div>
</div>

<script>
document.getElementById('sendMessageForm').addEventListener('submit', function(e) {
    const btn = document.getElementById('submitBtn');
    
    if (btn.disabled) {
        e.preventDefault();
        return;
    }
    
    btn.disabled = true;
    document.getElementById('buttonText').style.display = 'none';
    document.getElementById('loadingSpinner').style.display = 'flex';
    btn.classList.add('opacity-75', 'cursor-not-allowed', 'hover:scale-100');
});
</script>

<style>
@keyframes spin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}
.animate-spin {
    animation: spin 1s linear infinite;
}
</style>

@endsection