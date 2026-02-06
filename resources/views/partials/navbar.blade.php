<!-- Navbar -->
<header class="fixed top-0 left-0 right-0 h-15 bg-blue-900 text-white flex items-center justify-between px-3 z-50">
    <!-- Mobile Menu Button -->
    <button id="mobile-menu-btn" class="lg:hidden text-white text-xl p-2" aria-label="Open menu">
        <i class="fa-solid fa-bars"></i>
    </button>

    <!-- Title -->
    <div class="font-extrabold tracking-wider text-lg">
        LOCAL GOVERNMENT UNIT 2
    </div>

    <!-- Profile Dropdown -->
    <div class="relative">
        <button id="profile-dropdown" class="flex items-center gap-2 bg-white text-gray-900 px-3 py-2 rounded hover:bg-gray-100 transition-colors">
            <div class="w-8 h-8 rounded-full overflow-hidden">
                <img src="{{ asset('images/default-avatar.jpg') }}" alt="User" class="w-full h-full object-cover">
            </div>
            <i class="fa-solid fa-caret-down"></i>
        </button>

        <!-- Dropdown Menu -->
        <div id="profile-menu" class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200 py-1 hidden">
            <a href="" class="flex items-center px-4 py-2 text-gray-700 hover:bg-gray-100 transition-colors">
                <i class="fa-regular fa-user mr-2"></i>
                Profile
            </a>
            <a href="" class="flex items-center px-4 py-2 text-gray-700 hover:bg-gray-100 transition-colors">
                <i class="fa-solid fa-gear mr-2"></i>
                Settings
            </a>
            <hr class="my-1">
            <button id="logout-btn" class="flex items-center w-full px-4 py-2 text-gray-700 hover:bg-gray-100 transition-colors">
                <i class="fa-solid fa-right-from-bracket mr-2"></i>
                Logout
            </button>
        </div>
    </div>
</header>