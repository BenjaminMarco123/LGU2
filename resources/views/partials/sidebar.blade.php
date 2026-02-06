<aside id="sidebar"
  class="fixed lg:static inset-y-0 left-0 z-40 w-68 bg-blue-900 text-white flex flex-col shadow-xl
         transform -translate-x-full lg:translate-x-0 transition-transform duration-300
         h-screen lg:h-[calc(100vh-60px)] overflow-y-auto pt-15 lg:pt-0">

    <!-- User Profile -->
    <div class="bg-blue-950 p-4 border-b border-white border-opacity-15 flex-shrink-0">
        <div class="text-center">
            <div class="w-16 h-16 mx-auto mb-3 rounded-full overflow-hidden border-2 border-white">
                <img src="{{ asset('images/default-avatar.jpg') }}" alt="User" class="w-full h-full object-cover">
            </div>
            <div class="font-bold text-white">
                {{ auth()->user()->first_name ?? '' }} {{ auth()->user()->last_name ?? 'Guest' }}
            </div>
            <p class="text-xs text-gray-300 uppercase">{{ auth()->user()->role ?? 'Guest' }}</p>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 p-2 overflow-y-auto">

        <!-- Dashboard -->
        <div class="nav-group mb-2 bg-grey-100 bg-opacity-5 rounded-lg overflow-hidden">
            <a href="{{route('dashboard')}}"
               class="block p-3 flex items-center gap-3 font-semibold hover:bg-grey-100 hover:bg-opacity-10 transition-colors {{ request()->routeIs('dashboard') ? 'bg-white text-blue-900 font-bold' : '' }}">
                <i class="fa-solid fa-gauge"></i> Dashboard
            </a>
        </div>

        <!-- Legislative Measures -->
        <div class="nav-group mb-2 bg-grey-100 bg-opacity-5 rounded-lg overflow-hidden">
            <button class="nav-group-toggle w-full text-left p-3 flex items-center gap-3 font-semibold hover:bg-grey-100 hover:bg-opacity-10 transition-colors">
                <i class="fa-solid fa-gavel"></i>
                Management System
                <i class="fa-solid fa-chevron-down caret ml-auto transition-transform duration-200"></i>
            </button>
            <ul class="nav-sublist pl-8 pb-2 max-h-0 overflow-hidden transition-all duration-300">
                <li>
                    <a href="{{ route('committee.members') }}"
                       class="block py-2 px-2 rounded hover:bg-grey-100 hover:bg-opacity-20 transition-colors {{ request()->routeIs('committee.members') ? 'bg-white text-blue-900 font-bold' : '' }}">
                        Commitee Members
                    </a>
                </li>
                <li>
                    <a href="{{ route('schedules') }}"
                       class="block py-2 px-2 rounded hover:bg-grey-100 hover:bg-opacity-20 transition-colors {{ request()->routeIs('schedules') ? 'bg-white text-blue-900 font-bold' : '' }}">
                        Schedules
                    </a>
                </li>
            </ul>
        </div>

        <!-- Committee Module -->
        <div class="nav-group mb-2 bg-grey-100 bg-opacity-5 rounded-lg overflow-hidden">
            <button class="nav-group-toggle w-full text-left p-3 flex items-center gap-3 font-semibold hover:bg-grey-100 hover:bg-opacity-10 transition-colors">
                <i class="fa-solid fa-people-group"></i>
                Commitee Reports
                <i class="fa-solid fa-chevron-down caret ml-auto transition-transform duration-200"></i>
            </button>
            <ul class="nav-sublist pl-8 pb-2 max-h-0 overflow-hidden transition-all duration-300">
                <li>
                    <a href="{{ route('reports') }}"
                       class="block py-2 px-2 rounded hover:bg-grey-100 hover:bg-opacity-20 transition-colors {{ request()->routeIs('reports') ? 'bg-white text-blue-900 font-bold' : '' }}">
                        Report Generation
                    </a>
                </li>
            </ul>
        </div>

        <!-- User Management -->
        @if(auth()->user() && auth()->user()->role === 'Admin')
        <div class="nav-group mb-2 bg-grey-100 bg-opacity-5 rounded-lg overflow-hidden">
            <a href=""
               class="block p-3 flex items-center gap-3 font-semibold hover:bg-grey-100 hover:bg-opacity-10 transition-colors {{ request()->routeIs('users.index') ? 'bg-white text-blue-900 font-bold' : '' }}">
            </a>
        </div>
        @endif

        <!-- Authentication -->
        <div class="nav-group mb-2 bg-grey-100 bg-opacity-5 rounded-lg overflow-hidden">
            @guest
                <a href="{{ route('login') }}"
                   class="block p-3 flex items-center gap-3 font-semibold hover:bg-grey-100 hover:bg-opacity-10 transition-colors">
                    <i class="fa-solid fa-right-to-bracket"></i> Login
                </a>
                <a href="{{ route('register') }}"
                   class="block p-3 flex items-center gap-3 font-semibold hover:bg-grey-100 hover:bg-opacity-10 transition-colors">
                    <i class="fa-solid fa-user-plus"></i> Register
                </a>
            @else
                <form action="{{ route('logout') }}" method="POST" class="block">
                    @csrf
                    <button type="submit"
                            class="w-full text-left p-3 flex items-center gap-3 font-semibold hover:bg-grey-100 hover:bg-opacity-10 transition-colors">
                        <i class="fa-solid fa-right-from-bracket"></i> Logout
                    </button>
                </form>
            @endguest
        </div>
    </nav>
</aside>