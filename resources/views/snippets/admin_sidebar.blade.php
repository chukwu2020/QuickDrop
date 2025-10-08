<!-- snippets/admin_sidebar.blade.php -->
<aside class="hidden lg:flex w-64 min-h-screen bg-gradient-to-b from-indigo-600 to-indigo-800 text-white shadow-lg p-4 flex-col">
    <!-- Logo -->
    <a href="" class="text-2xl font-extrabold mb-10 text-center tracking-wide cursor-pointer hover:text-indigo-400 transition">
        QuickDrop Admin
    </a>

    <!-- Navigation -->
    <nav class="space-y-3 text-sm font-medium flex-1">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center p-3 bg-white/10 rounded-lg hover:bg-white/20 transition">
            <i class="ri-dashboard-line mr-3 text-xl"></i> Dashboard
        </a>

        <!-- Users Dropdown -->
        <div x-data="{ open: false }">
            <button @click="open = !open" class="w-full flex items-center justify-between p-3 bg-white/10 rounded-lg hover:bg-white/20 transition">
                <span class="flex items-center">
                    <i class="ri-user-line mr-3 text-xl"></i> Users
                </span>
                <i :class="open ? 'ri-arrow-up-s-line' : 'ri-arrow-down-s-line'" class="text-lg"></i>
            </button>
            <div x-show="open" class="ml-6 mt-1 space-y-1 text-white/80 text-sm" x-cloak>
                <a href="{{ route('users.list') }}" class="block py-1 hover:text-white">User List</a>
                <a href="{{ route('user.create') }}" class="block py-1 hover:text-white">Add New</a>
            </div>
        </div>

        <!-- Trackings Dropdown -->
        <div x-data="{ open: false }">
            <button @click="open = !open" class="w-full flex items-center justify-between p-3 bg-white/10 rounded-lg hover:bg-white/20 transition">
                <span class="flex items-center">
                    <i class="ri-map-pin-line mr-3 text-xl"></i> Trackings
                </span>
                <i :class="open ? 'ri-arrow-up-s-line' : 'ri-arrow-down-s-line'" class="text-lg"></i>
            </button>
            <div x-show="open" class="ml-6 mt-1 space-y-1 text-white/80 text-sm" x-cloak>
                <a href="{{ route('trackings.index') }}" class="block py-1 hover:text-white">All Tracking List</a>
                <a href="{{ route('trackings.create') }}" class="block py-1 hover:text-white">Create Tracking</a>
            </div>
        </div>

        <a href="{{ route('trackings.showLocation') }}" class="flex items-center p-3 bg-white/10 rounded-lg hover:bg-white/20 transition">
            <i class="ri-map-pin-time-line mr-3 text-xl"></i> Show Locations
        </a>

       

        <form method="POST" action="/logout" class="mt-auto">
            @csrf
            <button type="submit" class="flex items-center p-3 w-full text-left bg-red-500/80 hover:bg-red-600 rounded-lg transition">
                <i class="ri-logout-box-r-line mr-3 text-xl"></i> Logout
            </button>
        </form>
    </nav>
</aside>
PNM7RMSX