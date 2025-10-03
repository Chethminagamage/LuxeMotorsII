<div>
    <div class="max-w-md mx-auto bg-white border border-gray-200 rounded-lg shadow-md p-6">
        @if (session()->has('error'))
            <div class="text-red-500 text-center mb-4">{{ session('error') }}</div>
        @endif

        @if (session()->has('message'))
            <div class="text-green-500 text-center mb-4">{{ session('message') }}</div>
        @endif

        <h2 class="text-2xl font-bold text-center mb-6">Admin Login</h2>

        <form wire:submit.prevent="login">
            <div class="mb-4">
                <label for="email" class="block text-sm font-semibold text-gray-700">Email</label>
                <input type="email" id="email" wire:model="email" class="w-full p-2 border border-gray-300 rounded" required>
                @error('email') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div class="mb-4">
                <label for="password" class="block text-sm font-semibold text-gray-700">Password</label>
                <input type="password" id="password" wire:model="password" class="w-full p-2 border border-gray-300 rounded" required>
                @error('password') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <!-- reCAPTCHA -->
            @php
                $recaptchaService = new \App\Services\RecaptchaService();
            @endphp
            @if($recaptchaService->isEnabled())
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700">Security Verification</label>
                    <div class="flex justify-center mt-2">
                        <div class="g-recaptcha" 
                             data-sitekey="{{ $recaptchaService->getSiteKey() }}" 
                             data-theme="light"
                             data-callback="enableLivewireSubmit"
                             data-expired-callback="disableLivewireSubmit">
                        </div>
                    </div>
                    @error('recaptchaResponse') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
            @endif

            <div class="flex justify-center mb-8">
                <button type="submit" 
                        id="livewire-submit-button"
                        @if($recaptchaService->isEnabled()) disabled @endif
                        class="px-6 py-2 bg-red-600 text-white rounded-full hover:bg-red-700 disabled:opacity-50 disabled:cursor-not-allowed">
                    Admin Login
                </button>
            </div>
        </form>
    </div>

    @if($recaptchaService->isEnabled())
        <!-- reCAPTCHA Scripts -->
        <script src="https://www.google.com/recaptcha/api.js" async defer></script>
        <script>
            function enableLivewireSubmit() {
                document.getElementById('livewire-submit-button').disabled = false;
                // Update Livewire component with reCAPTCHA response
                @this.set('recaptchaResponse', grecaptcha.getResponse());
            }

            function disableLivewireSubmit() {
                document.getElementById('livewire-submit-button').disabled = true;
                @this.set('recaptchaResponse', '');
            }

            // Handle reCAPTCHA loading errors
            window.addEventListener('load', function() {
                if (typeof grecaptcha === 'undefined') {
                    console.warn('reCAPTCHA failed to load for Livewire admin login');
                    setTimeout(function() {
                        if (document.getElementById('livewire-submit-button').disabled) {
                            document.getElementById('livewire-submit-button').disabled = false;
                            const recaptchaContainer = document.querySelector('.g-recaptcha');
                            if (recaptchaContainer) {
                                recaptchaContainer.innerHTML = '<p class="text-yellow-600 text-sm">reCAPTCHA could not be loaded.</p>';
                            }
                        }
                    }, 5000);
                }
            });
        </script>
    @endif
</div>
