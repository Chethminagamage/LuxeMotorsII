<div class="space-y-6">

        <!-- Flash Messages -->
        @if (session()->has('profile_message'))
            <div class="bg-green-50 border border-green-200 rounded-lg p-4 card-shadow">
                <div class="flex items-center text-green-800">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    {{ session('profile_message') }}
                </div>
            </div>
        @endif

        @if (session()->has('password_message'))
            <div class="bg-green-50 border border-green-200 rounded-lg p-4 card-shadow">
                <div class="flex items-center text-green-800">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    {{ session('password_message') }}
                </div>
            </div>
        @endif

        <div class="bg-white shadow-lg rounded-lg overflow-hidden card-shadow">
            <!-- Tab Navigation -->
            <div class="border-b border-gray-200">
                <nav class="-mb-px flex">
                    <button wire:click="setActiveTab('profile')" 
                            class="w-1/3 py-4 px-1 text-center border-b-2 font-medium text-sm transition-colors {{ $activeTab === 'profile' ? 'border-admin-blue text-admin-blue' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                        Profile Information
                    </button>
                    <button wire:click="setActiveTab('password')" 
                            class="w-1/3 py-4 px-1 text-center border-b-2 font-medium text-sm transition-colors {{ $activeTab === 'password' ? 'border-admin-blue text-admin-blue' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                        Change Password
                    </button>
                    <button wire:click="setActiveTab('system')" 
                            class="w-1/3 py-4 px-1 text-center border-b-2 font-medium text-sm transition-colors {{ $activeTab === 'system' ? 'border-admin-blue text-admin-blue' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                        System Info
                    </button>
                </nav>
            </div>

            <!-- Tab Content -->
            <div class="p-6">
                <!-- Profile Tab -->
                @if($activeTab === 'profile')
                <div>
                    <div class="mb-6">
                        <h3 class="text-lg font-medium text-gray-900">Profile Information</h3>
                        <p class="mt-1 text-sm text-gray-600">Update your account's profile information and email address.</p>
                    </div>

                    <form wire:submit.prevent="updateProfile" class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                                <input wire:model="name" type="text" id="name" 
                                       class="mt-1 block w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-admin-blue focus:border-transparent transition-colors">
                                @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                                <input wire:model="email" type="email" id="email" 
                                       class="mt-1 block w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-admin-blue focus:border-transparent transition-colors">
                                @error('email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="flex justify-end">
                            <button type="submit" 
                                    class="bg-admin-blue text-white px-6 py-2 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-admin-blue transition-colors">
                                Update Profile
                            </button>
                        </div>
                    </form>
                </div>
                @endif

                <!-- Password Tab -->
                @if($activeTab === 'password')
                <div>
                    <div class="mb-6">
                        <h3 class="text-lg font-medium text-gray-900">Change Password</h3>
                        <p class="mt-1 text-sm text-gray-600">Ensure your account is using a long, random password to stay secure.</p>
                    </div>

                    <form wire:submit.prevent="updatePassword" class="space-y-6">
                        <div class="space-y-4">
                            <div>
                                <label for="current_password" class="block text-sm font-medium text-gray-700">Current Password</label>
                                <input wire:model="current_password" type="password" id="current_password" autocomplete="current-password"
                                       class="mt-1 block w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-admin-blue focus:border-transparent transition-colors">
                                @error('current_password') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="new_password" class="block text-sm font-medium text-gray-700">New Password</label>
                                    <input wire:model="new_password" type="password" id="new_password" autocomplete="new-password"
                                           class="mt-1 block w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-admin-blue focus:border-transparent transition-colors">
                                    @error('new_password') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label for="new_password_confirmation" class="block text-sm font-medium text-gray-700">Confirm New Password</label>
                                    <input wire:model="new_password_confirmation" type="password" id="new_password_confirmation" autocomplete="new-password"
                                           class="mt-1 block w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-admin-blue focus:border-transparent transition-colors">
                                    @error('new_password_confirmation') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>

                        <div class="flex justify-end">
                            <button type="submit" 
                                    class="bg-admin-blue text-white px-6 py-2 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-admin-blue transition-colors">
                                Update Password
                            </button>
                        </div>
                    </form>
                </div>
                @endif

                <!-- System Info Tab -->
                @if($activeTab === 'system')
                <div>
                    <div class="mb-6">
                        <h3 class="text-lg font-medium text-gray-900">System Information</h3>
                        <p class="mt-1 text-sm text-gray-600">General information about the system and your admin account.</p>
                    </div>

                    <div class="space-y-6">
                        <!-- Account Information -->
                        <div class="bg-gray-50 rounded-lg p-4">
                            <h4 class="text-md font-medium text-gray-900 mb-3">Account Information</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <p class="text-sm text-gray-600">Admin ID</p>
                                    <p class="font-medium">{{ $admin->id }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">Account Created</p>
                                    <p class="font-medium">{{ $admin->created_at->format('M d, Y H:i') }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">Last Updated</p>
                                    <p class="font-medium">{{ $admin->updated_at->format('M d, Y H:i') }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">Account Status</p>
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                        Active
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- System Information -->
                        <div class="bg-gray-50 rounded-lg p-4">
                            <h4 class="text-md font-medium text-gray-900 mb-3">System Information</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <p class="text-sm text-gray-600">Laravel Version</p>
                                    <p class="font-medium">{{ app()->version() }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">PHP Version</p>
                                    <p class="font-medium">{{ PHP_VERSION }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">Environment</p>
                                    <p class="font-medium">{{ config('app.env') }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">Timezone</p>
                                    <p class="font-medium">{{ config('app.timezone') }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Database Information -->
                        <div class="bg-gray-50 rounded-lg p-4">
                            <h4 class="text-md font-medium text-gray-900 mb-3">Database Statistics</h4>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div class="text-center">
                                    <div class="text-2xl font-bold text-blue-600">{{ \App\Models\MongoDB\Product::count() }}</div>
                                    <div class="text-sm text-gray-600">Products (MongoDB)</div>
                                </div>
                                <div class="text-center">
                                    <div class="text-2xl font-bold text-green-600">{{ \App\Models\Customer::count() }}</div>
                                    <div class="text-sm text-gray-600">Customers</div>
                                </div>
                                <div class="text-center">
                                    <div class="text-2xl font-bold text-purple-600">{{ \App\Models\Order::count() }}</div>
                                    <div class="text-sm text-gray-600">Orders</div>
                                </div>
                            </div>
                        </div>

                        <!-- Quick Actions -->
                        <div class="bg-gray-50 rounded-lg p-4">
                            <h4 class="text-md font-medium text-gray-900 mb-3">Quick Actions</h4>
                            <div class="flex flex-wrap gap-3">
                                <a href="{{ route('admin.product-management') }}" 
                                   class="inline-flex items-center px-4 py-2 border border-admin-blue rounded-lg text-sm font-medium text-admin-blue bg-white hover:bg-admin-blue hover:text-white transition-colors">
                                    Manage Products
                                </a>
                                <a href="{{ route('admin.order-management') }}" 
                                   class="inline-flex items-center px-4 py-2 border border-admin-blue rounded-lg text-sm font-medium text-admin-blue bg-white hover:bg-admin-blue hover:text-white transition-colors">
                                    Manage Orders
                                </a>
                                {{-- Customer management coming soon
                                <a href="{{ route('admin.customer-management') }}" 
                                   class="inline-flex items-center px-3 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                                    Manage Customers
                                </a>
                                --}}
                                <a href="{{ route('admin.analytics') }}" 
                                   class="inline-flex items-center px-4 py-2 border border-admin-blue rounded-lg text-sm font-medium text-admin-blue bg-white hover:bg-admin-blue hover:text-white transition-colors">
                                    View Analytics
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
