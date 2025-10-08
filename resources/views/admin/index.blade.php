@extends('layout.admin')

@section('content')
<div class="min-h-screen space-y-8 px-6 py-6 bg-center bg-no-repeat" style="background-image: url('assets/img/page-banner.jpg')">

    <!-- Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-black text-white rounded-xl p-6 shadow-lg">
            <p class="text-sm opacity-80">Total Users</p>
            <h2 class="text-3xl font-bold mt-2">{{ $totalUsers }}</h2>
        </div>

        <div class="bg-indigo-600 text-white rounded-xl p-6 shadow-lg">
            <p class="text-sm opacity-80">Total Shipments</p>
            <h2 class="text-3xl font-bold mt-2">{{ $totalShipments ?? 0 }}</h2>
        </div>

        <div class="bg-green-600 text-white rounded-xl p-6 shadow-lg">
            <p class="text-sm opacity-80">Active Trackings</p>
            <h2 class="text-3xl font-bold mt-2">{{ $activeTrackings ?? 0 }}</h2>
        </div>
    </div>

    <!-- Quick Actions -->
    <div>
        <h2 class="text-xl font-bold mb-4 text-gray-800">⚡ Quick Actions</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">

            <!-- Create User -->
            <a href="{{ route('user.create') }}" class="bg-white border rounded-xl shadow-md p-6 text-center hover:bg-gray-100 transition">
                <div class="text-4xl mb-2">👤</div>
                <h3 class="font-bold text-lg">Create User</h3>
                <p class="text-sm text-gray-500">Register new client</p>
            </a>

            <!-- View Users -->
            <a href="{{ route('users.list') }}" class="bg-white border rounded-xl shadow-md p-6 text-center hover:bg-gray-100 transition">
                <div class="text-4xl mb-2">📋</div>
                <h3 class="font-bold text-lg">View Users</h3>
                <p class="text-sm text-gray-500">Manage all users</p>
            </a>

            <!-- Create Tracking -->
            <a href="{{ route('trackings.create') }}" class="bg-white border rounded-xl shadow-md p-6 text-center hover:bg-gray-100 transition">
                <div class="text-4xl mb-2">🎯</div>
                <h3 class="font-bold text-lg">New Tracking</h3>
                <p class="text-sm text-gray-500">Generate tracking code</p>
            </a>

            <!-- Tracking List -->
            <a href="{{ route('trackings.index') }}" class="bg-white border rounded-xl shadow-md p-6 text-center hover:bg-gray-100 transition">
                <div class="text-4xl mb-2">📦</div>
                <h3 class="font-bold text-lg">All Trackings</h3>
                <p class="text-sm text-gray-500">Manage package tracking</p>
            </a>

            <!-- Update Location -->
         <a href="{{ route('trackings.index') }}" class="bg-white border rounded-xl shadow-md p-6 text-center hover:bg-gray-100 transition">
    <div class="text-4xl mb-2">🗺️</div>
    <h3 class="font-bold text-lg">Update Location</h3>
    <p class="text-sm text-gray-500">Edit live package location</p>
</a>



        </div>
    </div>
</div>
@endsection
