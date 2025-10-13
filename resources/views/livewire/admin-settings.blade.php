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

        @if (session()->has('twofa_message'))
            <div class="bg-green-50 border border-green-200 rounded-lg p-4 card-shadow">
                <div class="flex items-center text-green-800">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    {{ session('twofa_message') }}
                </div>
            </div>
        @endif

        <div class="bg-white shadow-lg rounded-lg overflow-hidden card-shadow">
            <!-- Tab Navigation -->
            <div class="border-b border-gray-200">
                <nav class="-mb-px flex">
                    <button wire:click="setActiveTab('profile')" 
                            class="w-1/4 py-4 px-1 text-center border-b-2 font-medium text-sm transition-colors {{ $activeTab === 'profile' ? 'border-admin-blue text-admin-blue' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                        Profile Information
                    </button>
                    <button wire:click="setActiveTab('password')" 
                            class="w-1/4 py-4 px-1 text-center border-b-2 font-medium text-sm transition-colors {{ $activeTab === 'password' ? 'border-admin-blue text-admin-blue' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                        Change Password
                    </button>
                    <button wire:click="setActiveTab('security')" 
                            class="w-1/4 py-4 px-1 text-center border-b-2 font-medium text-sm transition-colors {{ $activeTab === 'security' ? 'border-admin-blue text-admin-blue' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                        Two-Factor Auth
                    </button>
                    <button wire:click="setActiveTab('system')" 
                            class="w-1/4 py-4 px-1 text-center border-b-2 font-medium text-sm transition-colors {{ $activeTab === 'system' ? 'border-admin-blue text-admin-blue' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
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

                <!-- Security Tab (Two-Factor Authentication) -->
                @if($activeTab === 'security')
                <div>
                    <div class="mb-6">
                        <h3 class="text-lg font-medium text-gray-900">Two-Factor Authentication</h3>
                        <p class="mt-1 text-sm text-gray-600">Add additional security to your admin account using two-factor authentication.</p>
                    </div>

                    {{-- QR Code Setup (when secret exists but not confirmed) --}}
                    @if ($showingQrCode && $admin->two_factor_secret && !$admin->two_factor_confirmed_at)
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-6">
                            <h4 class="text-lg font-semibold text-blue-900 mb-4">Setup Two-Factor Authentication</h4>
                            
                            <div class="space-y-6">
                                {{-- QR Code Section --}}
                                <div>
                                    <h5 class="text-md font-medium text-gray-900 mb-3">Step 1: Scan QR Code</h5>
                                    <p class="text-sm text-gray-600 mb-4">
                                        Scan this QR code with your authenticator app (Google Authenticator, Authy, etc.)
                                    </p>

                                    <div class="flex items-start space-x-6">
                                        <div class="bg-white p-4 rounded-lg border-2 border-gray-200">
                                            @if($this->twoFactorQrCodeSvg)
                                                {!! $this->twoFactorQrCodeSvg !!}
                                            @else
                                                <div class="text-red-500 p-4 text-center">
                                                    <p>QR Code could not be generated</p>
                                                    <p class="text-xs mt-2">Check logs for details</p>
                                                </div>
                                            @endif
                                        </div>
                                        <div>
                                            <p class="text-sm font-medium text-gray-700 mb-2">Manual Setup Key:</p>
                                            <div class="bg-gray-100 p-3 rounded border">
                                                <code class="text-sm break-all">
                                                    {{ $admin->two_factor_secret ? decrypt($admin->two_factor_secret) : 'No secret available' }}
                                                </code>
                                            </div>
                                            <p class="text-xs text-gray-500 mt-2">Use this key if you can't scan the QR code</p>
                                        </div>
                                    </div>
                                </div>

                                {{-- Confirmation Section --}}
                                <div>
                                    <h5 class="text-md font-medium text-gray-900 mb-3">Step 2: Verify Setup</h5>
                                    <p class="text-sm text-gray-600 mb-4">
                                        Enter the 6-digit code from your authenticator app to complete setup.
                                    </p>

                                    <form wire:submit.prevent="confirmTwoFactorAuthentication" class="space-y-4">
                                        <div class="max-w-xs">
                                            <label for="twoFactorCode" class="block text-sm font-medium text-gray-700 mb-2">
                                                Verification Code
                                            </label>
                                            <input type="text" 
                                                   id="twoFactorCode" 
                                                   wire:model.defer="twoFactorCode"
                                                   class="mt-1 block w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-admin-blue focus:border-transparent transition-colors text-center text-lg font-mono"
                                                   placeholder="000000"
                                                   maxlength="6"
                                                   pattern="[0-9]{6}">
                                            @error('twoFactorCode')
                                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                            @enderror
                                        </div>

                                        <button type="submit" 
                                                class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 transition-colors"
                                                wire:loading.attr="disabled"
                                                wire:target="confirmTwoFactorAuthentication">
                                            <span wire:loading.remove wire:target="confirmTwoFactorAuthentication">Complete Setup</span>
                                            <span wire:loading wire:target="confirmTwoFactorAuthentication">Verifying...</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if (!$admin->hasEnabledTwoFactorAuthentication())
                        {{-- Enable 2FA --}}
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
                            <div class="flex items-start">
                                <svg class="w-5 h-5 text-yellow-600 mt-0.5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                </svg>
                                <div>
                                    <h4 class="text-sm font-semibold text-yellow-800 mb-1">Two-Factor Authentication is Disabled</h4>
                                    <p class="text-sm text-yellow-700">Your admin account is not protected by two-factor authentication. Enable it now for enhanced security.</p>
                                </div>
                            </div>
                        </div>

                        <div>
                            <h4 class="text-md font-medium text-gray-900 mb-3">Enable Two-Factor Authentication</h4>
                            <p class="text-sm text-gray-600 mb-4">
                                When two-factor authentication is enabled, you will be prompted for a secure, random token during authentication. You may retrieve this token from your phone's Google Authenticator application.
                            </p>

                            <form wire:submit.prevent="enableTwoFactorAuthentication" class="space-y-4">
                                <div>
                                    <label for="twoFactorPassword" class="block text-sm font-medium text-gray-700 mb-2">
                                        Confirm Password
                                    </label>
                                    <input type="password" 
                                           id="twoFactorPassword" 
                                           wire:model.defer="twoFactorPassword"
                                           class="mt-1 block w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-admin-blue focus:border-transparent transition-colors"
                                           placeholder="Enter your password to continue"
                                           required>
                                    @error('twoFactorPassword')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <button type="submit" 
                                        class="bg-admin-blue text-white px-6 py-2 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-admin-blue transition-colors"
                                        wire:loading.attr="disabled"
                                        wire:target="enableTwoFactorAuthentication">
                                    <span wire:loading.remove wire:target="enableTwoFactorAuthentication">Enable Two-Factor Authentication</span>
                                    <span wire:loading wire:target="enableTwoFactorAuthentication">Enabling...</span>
                                </button>
                            </form>
                        </div>
                    @else
                        {{-- 2FA is enabled --}}
                        <div class="space-y-6">
                            <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                                <div class="flex items-start">
                                    <svg class="w-5 h-5 text-green-600 mt-0.5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                    <div>
                                        <h4 class="text-sm font-semibold text-green-800 mb-1">Two-Factor Authentication is Active</h4>
                                        <p class="text-sm text-green-700">Your admin account is protected by two-factor authentication.</p>
                                    </div>
                                </div>
                            </div>

                            @if ($showingQrCode)
                                {{-- QR Code Setup --}}
                                <div class="bg-gray-50 rounded-lg p-6">
                                    <h5 class="text-md font-medium text-gray-900 mb-3">Step 1: Scan QR Code</h5>
                                    <p class="text-sm text-gray-600 mb-4">
                                        Scan the following QR code using your phone's authenticator application or enter the setup key manually.
                                    </p>

                                    <div class="flex items-start space-x-6">
                                        <div class="bg-white p-4 rounded-lg border-2 border-gray-200">
                                            @if($this->twoFactorQrCodeSvg)
                                                {!! $this->twoFactorQrCodeSvg !!}
                                            @else
                                                <div class="text-red-500 p-4">QR Code could not be generated</div>
                                            @endif
                                        </div>
                                        <div>
                                            <p class="text-sm font-medium text-gray-700 mb-2">Setup Key:</p>
                                            <p class="font-mono text-sm bg-gray-100 p-3 rounded border break-all">
                                                {{ decrypt($admin->two_factor_secret) }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            @if ($showingConfirmation)
                                {{-- Confirmation Step --}}
                                <div class="bg-gray-50 rounded-lg p-6">
                                    <h4 class="text-md font-medium text-gray-900 mb-3">Confirm Setup</h4>
                                    <p class="text-sm text-gray-600 mb-4">
                                        To finish enabling two-factor authentication, scan the QR code above using your phone's authenticator application or enter the setup key and provide the generated OTP code.
                                    </p>

                                    <form wire:submit.prevent="confirmTwoFactorAuthentication" class="space-y-4">
                                        <div>
                                            <label for="twoFactorCode" class="block text-sm font-medium text-gray-700 mb-2">
                                                Authentication Code
                                            </label>
                                            <input type="text" 
                                                   id="twoFactorCode" 
                                                   wire:model="twoFactorCode"
                                                   class="mt-1 block w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-admin-blue focus:border-transparent transition-colors"
                                                   placeholder="Enter 6-digit code"
                                                   maxlength="6">
                                            @error('twoFactorCode')
                                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                            @enderror
                                        </div>

                                        <button type="submit" 
                                                class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 transition-colors"
                                                wire:loading.attr="disabled">
                                            <span wire:loading.remove>Confirm Setup</span>
                                            <span wire:loading>Confirming...</span>
                                        </button>
                                    </form>
                                </div>
                            @endif

                            @if (!$showingQrCode && !$showingConfirmation)
                                {{-- 2FA Management --}}
                                <div class="space-y-4">
                                    <div>
                                        <h4 class="text-md font-medium text-gray-900 mb-2">Recovery Codes</h4>
                                        <p class="text-sm text-gray-600 mb-4">
                                            Store these recovery codes in a secure password manager. They can be used to recover access to your account if your two-factor authentication device is lost.
                                        </p>

                                        <div class="flex space-x-3 mb-4">
                                            <button wire:click="$set('showingRecoveryCodes', true)" 
                                                    class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 transition-colors text-sm">
                                                Show Recovery Codes
                                            </button>

                                            <button wire:click="regenerateRecoveryCodes" 
                                                    class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-colors text-sm"
                                                    wire:confirm="Are you sure you want to regenerate recovery codes? This will invalidate all existing recovery codes.">
                                                Regenerate Recovery Codes
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            @if ($showingRecoveryCodes)
                                {{-- Recovery Codes --}}
                                <div class="bg-gray-50 rounded-lg p-6">
                                    <h4 class="text-md font-medium text-gray-900 mb-3">Recovery Codes</h4>
                                    <p class="text-sm text-gray-600 mb-4">
                                        Store these recovery codes in a secure password manager. They can be used to recover access to your account if your two-factor authentication device is lost.
                                    </p>

                                    <div class="bg-white rounded-lg p-4 border">
                                        <div class="grid grid-cols-2 gap-2 font-mono text-sm">
                                            @foreach (json_decode(decrypt($admin->two_factor_recovery_codes), true) as $code)
                                                <div class="bg-gray-100 px-3 py-2 rounded">{{ $code }}</div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            @endif

                            {{-- Disable 2FA --}}
                            <div class="pt-6 border-t border-gray-200">
                                <h4 class="text-md font-medium text-gray-900 mb-3">Disable Two-Factor Authentication</h4>
                                <p class="text-sm text-gray-600 mb-4">
                                    If you wish to disable two-factor authentication, confirm your password below.
                                </p>

                                <form wire:submit.prevent="disableTwoFactorAuthentication" class="space-y-4">
                                    <div>
                                        <label for="disable_twoFactorPassword" class="block text-sm font-medium text-gray-700 mb-2">
                                            Confirm Password
                                        </label>
                                        <input type="password" 
                                               id="disable_twoFactorPassword" 
                                               wire:model="twoFactorPassword"
                                               class="mt-1 block w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-colors"
                                               placeholder="Enter your password to disable 2FA">
                                        @error('twoFactorPassword')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <button type="submit" 
                                            class="bg-red-600 text-white px-6 py-2 rounded-lg hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 transition-colors"
                                            wire:confirm="Are you sure you want to disable two-factor authentication? This will make your account less secure."
                                            wire:loading.attr="disabled">
                                        <span wire:loading.remove>Disable Two-Factor Authentication</span>
                                        <span wire:loading>Disabling...</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endif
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

                        

                        <!-- Database Information -->
                        <div class="bg-gray-50 rounded-lg p-4">
                            <h4 class="text-md font-medium text-gray-900 mb-3">Database Statistics</h4>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div class="text-center">
                                    <div class="text-2xl font-bold text-blue-600">{{ \App\Models\MongoDB\Product::count() }}</div>
                                    <div class="text-sm text-gray-600">Products</div>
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
