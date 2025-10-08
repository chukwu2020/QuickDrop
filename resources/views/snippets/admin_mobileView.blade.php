<div x-data="{ open: false }" class="lg:hidden bg-indigo-800 text-white sticky top-0 z-50">
    <!-- Top Bar -->
    <div class="flex items-center justify-between p-4">
      <a href="{{route('admin.dashboard')}}">  <div class="text-3xl font-bold">QuickDrop Admin</div></a>
    
        <button @click="open = !open" class="text-white text-3xl focus:outline-none">
            <i class="ri-menu-line"></i>
        </button>
    </div>

    <!-- Slide Down Menu -->
    <div x-show="open" x-transition @click.away="open = false" class="bg-indigo-900 divide-y divide-white/10">
        <a href="{{ route('admin.dashboard') }}" 
           @click="open = false" 
           class="block px-4 py-3 hover:bg-indigo-700">Dashboard</a>

        <a href="{{ route('users.list') }}" 
           @click="open = false" 
           class="block px-4 py-3 hover:bg-indigo-700">User List</a>

        <a href="{{ route('user.create') }}" 
           @click="open = false" 
           class="block px-4 py-3 hover:bg-indigo-700">Add New User</a>

        <a href="{{ route('trackings.index') }}" 
           @click="open = false" 
           class="block px-4 py-3 hover:bg-indigo-700">Tracking List</a>

        <a href="{{ route('trackings.create') }}" 
           @click="open = false" 
           class="block px-4 py-3 hover:bg-indigo-700">Create Tracking</a>

        <a href="{{ route('trackings.showLocation') }}" 
           @click="open = false" 
           class="block px-4 py-3 hover:bg-indigo-700">Show Locations</a>

        <a href="/admin/settings" 
           @click="open = false" 
           class="block px-4 py-3 hover:bg-indigo-700">Settings</a>

        <form method="POST" action="/logout">
            @csrf
            <button type="submit" 
                class="block w-full text-left px-4 py-3 bg-red-600 hover:bg-red-700">
                Logout
            </button>
        </form>
    </div>
</div>
