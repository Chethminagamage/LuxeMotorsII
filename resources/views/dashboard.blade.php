<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - LuxeMotors</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-black text-white font-inter antialiased">
    
    <!-- Navigation -->
    <nav class="bg-black border-b border-gray-800">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex justify-between items-center h-16">
                <!-- Logo & Back to Home -->
                <div class="flex items-center space-x-6">
                    <a href="{{ route('home') }}" class="text-white text-xl font-semibold">
                        🚗 LuxeMotors
                        <div class="text-xs text-yellow-400 -mt-1">CUSTOMER PORTAL</div>
                    </a>
                    <a href="{{ route('home') }}" class="text-gray-400 hover:text-yellow-400 text-sm transition-colors">
                        ← Back to Home
                    </a>
                </div>
                
                <!-- User Menu -->
                <div class="flex items-center space-x-4">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-yellow-400 rounded-full flex items-center justify-center">
                            <span class="text-black font-semibold text-sm">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                        </div>
                        <span class="text-sm font-medium">{{ Auth::user()->name }}</span>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-gray-400 hover:text-red-400 text-sm transition-colors">
                            Sign Out
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Dashboard Content -->
    <div class="min-h-screen bg-black">
        <div class="max-w-7xl mx-auto px-6 py-12">
            <!-- Welcome Header -->
            <div class="mb-12">
                <h1 class="text-4xl font-bold text-white mb-2">
                    Welcome back, {{ explode(' ', Auth::user()->name)[0] }}!
                </h1>
                <p class="text-gray-400">Your luxury vehicle journey continues here.</p>
            </div>

            <!-- Dashboard Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
                <!-- Favorites Card -->
                <div class="bg-gray-900 border border-gray-800 rounded-lg p-6 hover:border-yellow-400 transition-colors">
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="w-10 h-10 bg-yellow-400/10 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-white font-semibold">Favorites</h3>
                            <p class="text-gray-400 text-sm">0 vehicles</p>
                        </div>
                    </div>
                    <a href="#" class="text-yellow-400 hover:text-yellow-300 text-sm font-medium">View All →</a>
                </div>

                <!-- Purchase History Card -->
                <div class="bg-gray-900 border border-gray-800 rounded-lg p-6 hover:border-yellow-400 transition-colors">
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="w-10 h-10 bg-yellow-400/10 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-white font-semibold">Purchases</h3>
                            <p class="text-gray-400 text-sm">0 orders</p>
                        </div>
                    </div>
                    <a href="#" class="text-yellow-400 hover:text-yellow-300 text-sm font-medium">View History →</a>
                </div>

                <!-- Appointments Card -->
                <div class="bg-gray-900 border border-gray-800 rounded-lg p-6 hover:border-yellow-400 transition-colors">
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="w-10 h-10 bg-yellow-400/10 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3a1 1 0 011-1h6a1 1 0 011 1v4h4a1 1 0 011 1v11a3 3 0 01-3 3H6a3 3 0 01-3-3V8a1 1 0 011-1h4z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-white font-semibold">Appointments</h3>
                            <p class="text-gray-400 text-sm">No upcoming</p>
                        </div>
                    </div>
                    <a href="#" class="text-yellow-400 hover:text-yellow-300 text-sm font-medium">Schedule →</a>
                </div>

                <!-- Profile Card -->
                <div class="bg-gray-900 border border-gray-800 rounded-lg p-6 hover:border-yellow-400 transition-colors">
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="w-10 h-10 bg-yellow-400/10 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-white font-semibold">Profile</h3>
                            <p class="text-gray-400 text-sm">Manage account</p>
                        </div>
                    </div>
                    <a href="#" class="text-yellow-400 hover:text-yellow-300 text-sm font-medium">Settings →</a>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="bg-gray-900 border border-gray-800 rounded-lg p-8">
                <h2 class="text-2xl font-bold text-white mb-6">Recent Activity</h2>
                <div class="text-center py-12">
                    <svg class="mx-auto w-16 h-16 text-gray-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                    <p class="text-gray-400 mb-4">No recent activity</p>
                    <a href="{{ route('home') }}" class="bg-yellow-400 hover:bg-yellow-500 text-black px-6 py-2 rounded text-sm font-medium transition-colors">
                        Start Browsing Vehicles
                    </a>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
