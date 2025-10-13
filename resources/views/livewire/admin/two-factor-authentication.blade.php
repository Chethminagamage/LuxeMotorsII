<div class="bg-white rounded-lg shadow-sm border border-gray-200">
    <div class="p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Two-Factor Authentication</h3>
        <p class="text-sm text-gray-600 mb-6">
            Add additional security to your admin account using two-factor authentication.
        </p>

        @if (session('status'))
            <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded-md">
                <div class="text-sm text-green-600">
                    {{ session('status') }}
                </div>
            </div>
        @endif

        @if (!Auth::user()->hasEnabledTwoFactorAuthentication())
            {{-- Enable 2FA --}}
            <div>
                <h4 class="text-md font-medium text-gray-900 mb-3">Enable Two-Factor Authentication</h4>
                <p class="text-sm text-gray-600 mb-4">
                    When two-factor authentication is enabled, you will be prompted for a secure, random token during authentication. You may retrieve this token from your phone's Google Authenticator application.
                </p>

                <form wire:submit.prevent="enableTwoFactorAuthentication">
                    <div class="mb-4">
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                            Confirm Password
                        </label>
                        <input type="password" 
                               id="password" 
                               wire:model="password"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-yellow-500 focus:border-transparent"
                               placeholder="Enter your password to continue">
                        @error('password')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" 
                            class="bg-yellow-600 text-white px-4 py-2 rounded-md hover:bg-yellow-700 focus:ring-2 focus:ring-yellow-500 focus:ring-offset-2 transition-colors"
                            wire:loading.attr="disabled">
                        <span wire:loading.remove>Enable</span>
                        <span wire:loading>Enabling...</span>
                    </button>
                </form>
            </div>
        @else
            {{-- 2FA is enabled --}}
            <div class="space-y-6">
                @if ($showingQrCode)
                    {{-- QR Code Setup --}}
                    <div>
                        <h4 class="text-md font-medium text-gray-900 mb-3">Scan QR Code</h4>
                        <p class="text-sm text-gray-600 mb-4">
                            Scan the following QR code using your phone's authenticator application or enter the setup key manually.
                        </p>

                        <div class="flex items-start space-x-6">
                            <div class="bg-white p-4 rounded-lg border-2 border-gray-200">
                                {!! $this->twoFactorQrCodeSvg !!}
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-700 mb-2">Setup Key:</p>
                                <p class="font-mono text-sm bg-gray-100 p-2 rounded border break-all">
                                    {{ decrypt(Auth::user()->two_factor_secret) }}
                                </p>
                            </div>
                        </div>
                    </div>
                @endif

                @if ($showingConfirmation)
                    {{-- Confirmation Step --}}
                    <div>
                        <h4 class="text-md font-medium text-gray-900 mb-3">Confirm Setup</h4>
                        <p class="text-sm text-gray-600 mb-4">
                            To finish enabling two-factor authentication, scan the QR code above using your phone's authenticator application or enter the setup key and provide the generated OTP code.
                        </p>

                        <form wire:submit.prevent="confirmTwoFactorAuthentication">
                            <div class="mb-4">
                                <label for="code" class="block text-sm font-medium text-gray-700 mb-2">
                                    Authentication Code
                                </label>
                                <input type="text" 
                                       id="code" 
                                       wire:model="code"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-yellow-500 focus:border-transparent"
                                       placeholder="Enter 6-digit code"
                                       maxlength="6">
                                @error('code')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <button type="submit" 
                                    class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition-colors"
                                    wire:loading.attr="disabled">
                                <span wire:loading.remove>Confirm</span>
                                <span wire:loading>Confirming...</span>
                            </button>
                        </form>
                    </div>
                @endif

                @if (!$showingQrCode && !$showingConfirmation)
                    {{-- 2FA Management --}}
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <div>
                                <h4 class="text-md font-medium text-gray-900">Two-Factor Authentication Enabled</h4>
                                <p class="text-sm text-gray-600">Two-factor authentication is currently enabled for your account.</p>
                            </div>
                            <div class="flex items-center">
                                <svg class="w-5 h-5 text-green-600 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                <span class="text-sm font-medium text-green-600">Active</span>
                            </div>
                        </div>

                        <div class="flex space-x-3">
                            <button wire:click="$set('showingRecoveryCodes', true)" 
                                    class="bg-gray-600 text-white px-4 py-2 rounded-md hover:bg-gray-700 focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition-colors text-sm">
                                Show Recovery Codes
                            </button>

                            <button wire:click="regenerateRecoveryCodes" 
                                    class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors text-sm"
                                    wire:confirm="Are you sure you want to regenerate recovery codes? This will invalidate all existing recovery codes.">
                                Regenerate Recovery Codes
                            </button>
                        </div>
                    </div>
                @endif

                @if ($showingRecoveryCodes)
                    {{-- Recovery Codes --}}
                    <div>
                        <h4 class="text-md font-medium text-gray-900 mb-3">Recovery Codes</h4>
                        <p class="text-sm text-gray-600 mb-4">
                            Store these recovery codes in a secure password manager. They can be used to recover access to your account if your two-factor authentication device is lost.
                        </p>

                        <div class="bg-gray-100 p-4 rounded-lg">
                            <div class="grid grid-cols-2 gap-2 font-mono text-sm">
                                @foreach (json_decode(decrypt(Auth::user()->two_factor_recovery_codes), true) as $code)
                                    <div class="bg-white px-3 py-2 rounded border">{{ $code }}</div>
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

                    <form wire:submit.prevent="disableTwoFactorAuthentication">
                        <div class="mb-4">
                            <label for="disable_password" class="block text-sm font-medium text-gray-700 mb-2">
                                Confirm Password
                            </label>
                            <input type="password" 
                                   id="disable_password" 
                                   wire:model="password"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-red-500 focus:border-transparent"
                                   placeholder="Enter your password to disable 2FA">
                            @error('password')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit" 
                                class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition-colors"
                                wire:confirm="Are you sure you want to disable two-factor authentication? This will make your account less secure."
                                wire:loading.attr="disabled">
                            <span wire:loading.remove>Disable</span>
                            <span wire:loading>Disabling...</span>
                        </button>
                    </form>
                </div>
            </div>
        @endif
    </div>
</div>