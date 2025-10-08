<div class="block lg:hidden w-full">
    <div class="mobile-nav-wrap relative " style="display: flex; flex:content;">
        <!-- Hamburger Icon -->
        <div id="hamburger" class="p-4 cursor-pointer">
            <i class="fal fa-bars text-4xl text-gray-800"></i>
        </div>

        <!-- Mobile Nav -->
        <div class="mobile-nav fixed inset-0 bg-white z-50 hidden flex flex-col overflow-y-auto">
            <!-- Header with Close Button -->
            <div class="flex items-center justify-between px-4 py-3 border-b">
                <span class="text-lg font-semibold">Menu</span>
                <button type="button" class="close-nav text-gray-600 text-2xl">
                    <i class="fal fa-times-circle"></i>
                </button>
            </div>

            <!-- Nav Links -->
            <nav class="sidebar-nav px-4 py-4">
                <ul class="space-y-2">
                    <li><a class="block text-gray-800 hover:text-blue-600" href="/">Home</a></li>
                    <li><a class="block text-gray-800 hover:text-blue-600" href="{{ route('about.us') }}">About</a></li>
                    <li><a class="block text-gray-800 hover:text-blue-600" href="{{ route('Our.services') }}">Services</a></li>
                    <li><a class="block text-gray-800 hover:text-blue-600" href="{{ route('News.us') }}">News</a></li>
                    <li><a class="block text-gray-800 hover:text-blue-600" href="{{ route('contact.us') }}">Contact</a></li>
                </ul>
            </nav>

            <!-- Action Bar -->
            <div class="action-bar bg-blue-900 text-white px-4 py-6 space-y-6">
                <div class="flex items-start space-x-3">
                    <i class="fal fa-map-marked-alt text-xl"></i>
                    <div>

                              <a href="{{ route('track.code') }}" class="block mb-5 w-full text-center bg-green-500 text-white py-2 rounded hover:bg-green-600 transition">Track Your Shipment</a>
                        <h5 class="font-bold">Visit our location:</h5>
                        <span>B2, Miranda City Tower New York, USA</span>
                    </div>
                </div>
                <div class="flex items-start space-x-3">
                    <i class="fal fa-clock text-xl"></i>
                    <div>
                        <h5 class="font-bold">Opening Hours:</h5>
                        <span>Mon-Fri 8am-5pm</span>
                    </div>
                </div>
                <div class="flex items-start space-x-3">
                    <i class="fal fa-envelope text-xl"></i>
                    <div>
                        <h5 class="font-bold">Send us mail:</h5>
                        <span>support@quickdrop-express.com</span>
                    </div>
                </div>
                <div class="flex items-start space-x-3">
                    <i class="fal fa-phone-volume text-xl"></i>
                    <div>
                        <h5 class="font-bold">Toll free number:</h5>
                        <span>+44 (7742) 663‑627</span>
                    </div>
                </div>
                <a href="{{ route('track.code') }}" class="block w-full text-center bg-green-500 text-white py-2 rounded hover:bg-green-600 transition">Track Your Shipment</a>
            </div>
        </div>

        <!-- Overlay -->
        <div class="overlay fixed inset-0 bg-black bg-opacity-50 z-40 hidden"></div>
    </div>
</div>
<script>
    const hamburger = document.getElementById('hamburger');
    const mobileNav = document.querySelector('.mobile-nav');
    const overlay = document.querySelector('.overlay');
    const closeBtn = document.querySelector('.close-nav');

    hamburger.addEventListener('click', () => {
        mobileNav.classList.remove('hidden');
        overlay.classList.remove('hidden');
    });

    const closeMenu = () => {
        mobileNav.classList.add('hidden');
        overlay.classList.add('hidden');
    };

    closeBtn.addEventListener('click', closeMenu);
    overlay.addEventListener('click', closeMenu);
</script>
