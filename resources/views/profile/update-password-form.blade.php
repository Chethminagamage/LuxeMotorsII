<div>
    <p class="text-gray-600 mb-6">Ensure your account is using a long, random password to stay secure.</p>

    <form wire:submit="updatePassword" class="space-y-6">
        {{-- Current Password --}}
        <div>
            <label for="current_password" class="form-label">Current Password</label>
            <input id="current_password" type="password" class="form-input" 
                   wire:model="state.current_password" autocomplete="current-password" required />
            @error('current_password')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- New Password --}}
        <div>
            <label for="password" class="form-label">New Password</label>
            <input id="password" type="password" class="form-input" 
                   wire:model="state.password" autocomplete="new-password" required />
            @error('password')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Confirm Password --}}
        <div>
            <label for="password_confirmation" class="form-label">Confirm New Password</label>
            <input id="password_confirmation" type="password" class="form-input" 
                   wire:model="state.password_confirmation" autocomplete="new-password" required />
            @error('password_confirmation')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Password Requirements --}}
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
            <h4 class="text-sm font-medium text-blue-900 mb-2">Password Requirements:</h4>
            <ul class="text-sm text-blue-800 space-y-1">
                <li>• At least 8 characters long</li>
                <li>• Include uppercase and lowercase letters</li>
                <li>• Include at least one number</li>
                <li>• Include at least one special character</li>
            </ul>
        </div>

        {{-- Form Actions --}}
        <div class="flex items-center justify-between pt-6 border-t border-gray-200">
            <div class="flex items-center">
                @if (session('status'))
                    <p class="text-sm text-green-600 font-medium">
                        Password updated successfully!
                    </p>
                @endif
            </div>
            
            <button type="submit" class="btn-primary" wire:loading.attr="disabled">
                <span wire:loading.remove wire:target="updatePassword">Update Password</span>
                <span wire:loading wire:target="updatePassword">Updating...</span>
            </button>
        </div>
    </form>
</div>
