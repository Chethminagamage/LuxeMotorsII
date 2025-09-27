@props(['active' => null])

<aside class="w-64 sidebar-gradient text-white flex-shrink-0 shadow-2xl">
    <!-- Logo Section -->
    <div class="p-6 border-b border-blue-600/50">
        <div class="flex items-center space-x-3">
            <div class="w-10 h-10 bg-luxury-gold rounded-lg flex items-center justify-center">
                <svg class="w-6 h-6 text-luxury-dark" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <h1 class="text-xl font-bold">
                    <span class="text-luxury-gold">Luxe</span>Motors
                </h1>
                <p class="text-blue-200 text-xs">Admin Panel</p>
            </div>
        </div>
    </div>

    <!-- Navigation Menu -->
    <nav class="flex-1 px-4 py-6 space-y-2">
        <!-- Dashboard -->
        <x-admin.nav-item 
            :href="route('admin.dashboard')" 
            :active="request()->routeIs('admin.dashboard')"
            icon="home">
            Dashboard
        </x-admin.nav-item>

        <!-- Orders -->
        <x-admin.nav-item 
            :href="route('admin.order-management')" 
            :active="request()->routeIs('admin.order-management')"
            icon="shopping-bag">
            Orders
            @if($pendingOrdersCount ?? 0 > 0)
                <span class="ml-auto bg-red-500 text-white text-xs px-2 py-1 rounded-full">
                    {{ $pendingOrdersCount }}
                </span>
            @endif
        </x-admin.nav-item>

        <!-- Products -->
        <x-admin.nav-item 
            :href="route('admin.product-management')" 
            :active="request()->routeIs('admin.product-management')"
            icon="cube">
            Products
        </x-admin.nav-item>

        <!-- Customers -->
        <x-admin.nav-item 
            :href="route('admin.customer-management')" 
            :active="request()->routeIs('admin.customer-management')"
            icon="users">
            Customers
        </x-admin.nav-item>

        <!-- Analytics -->
        <x-admin.nav-item 
            :href="route('admin.analytics')" 
            :active="request()->routeIs('admin.analytics')"
            icon="chart-bar">
            Analytics
        </x-admin.nav-item>

        <!-- Settings -->
        <div class="pt-4 border-t border-blue-600/30">
            <x-admin.nav-item 
                :href="route('admin.settings')" 
                :active="request()->routeIs('admin.settings')"
                icon="cog">
                Settings
            </x-admin.nav-item>
        </div>
    </nav>

    <!-- Footer -->
    <div class="p-4 border-t border-blue-600/50">
        <div class="flex items-center space-x-3 text-sm">
            <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                </svg>
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-white font-medium truncate">
                    {{ Auth::user()->name }}
                </p>
                <p class="text-blue-200 text-xs">Administrator</p>
            </div>
        </div>
        
        <!-- Logout Button -->
        <form method="POST" action="{{ route('admin.logout') }}" class="mt-3">
            @csrf
            <button type="submit" 
                    class="w-full flex items-center justify-center px-3 py-2 text-sm text-blue-200 hover:text-white hover:bg-blue-600/50 rounded-lg transition-colors duration-200">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
                Sign Out
            </button>
        </form>
    </div>
</aside>