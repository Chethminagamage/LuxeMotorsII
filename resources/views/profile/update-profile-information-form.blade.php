<div>
    <h2 class="text-2xl font-bold text-gray-900 mb-2">Profile Information</h2>
    <p class="text-gray-600 mb-6">Update your account's profile information and email address.</p>

    <form wire:submit="updateProfileInformation" class="space-y-6">
        {{-- Profile Photo Section --}}
        @if (Laravel\Jetstream\Jetstream::managesProfilePhotos())
            <div x-data="{photoName: null, photoPreview: null}" class="mb-6">
                <label class="form-label">Profile Photo</label>
                
                {{-- Hidden File Input --}}
                <input type="file" id="photo" class="hidden"
                        wire:model.live="photo"
                        x-ref="photo"
                        x-on:change="
                                photoName = $refs.photo.files[0].name;
                                const reader = new FileReader();
                                reader.onload = (e) => {
                                    photoPreview = e.target.result;
                                };
                                reader.readAsDataURL($refs.photo.files[0]);
                        " />

                <div class="flex items-center space-x-6">
                    {{-- Current/Preview Photo --}}
                    <div class="flex-shrink-0">
                        <div x-show="! photoPreview">
                            <img src="{{ $this->user->profile_photo_url }}" alt="{{ $this->user->name }}" 
                                 class="w-20 h-20 rounded-full object-cover border-4 border-gray-200">
                        </div>
                        <div x-show="photoPreview" style="display: none;">
                            <div class="w-20 h-20 rounded-full bg-cover bg-no-repeat bg-center border-4 border-gray-200"
                                 x-bind:style="'background-image: url(\'' + photoPreview + '\');'">
                            </div>
                        </div>
                    </div>
                    
                    {{-- Photo Actions --}}
                    <div class="space-x-3">
                        <button type="button" class="btn-secondary" x-on:click.prevent="$refs.photo.click()">
                            Select New Photo
                        </button>
                        @if ($this->user->profile_photo_path)
                            <button type="button" class="btn-secondary" wire:click="deleteProfilePhoto">
                                Remove Photo
                            </button>
                        @endif
                    </div>
                </div>
                
                @error('photo')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        @endif

        {{-- Name Field --}}
        <div class="mb-6">
            <label for="name" class="form-label">Full Name</label>
            <input id="name" type="text" class="form-input" wire:model="state.name" required autocomplete="name" />
            @error('name')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Email Field --}}
        <div class="mb-6">
            <label for="email" class="form-label">Email Address</label>
            <input id="email" type="email" class="form-input" wire:model="state.email" required autocomplete="username" />
            @error('email')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror

            @if (Laravel\Fortify\Features::enabled(Laravel\Fortify\Features::emailVerification()) && ! $this->user->hasVerifiedEmail())
                <div class="mt-3 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                    <p class="text-sm text-yellow-800">
                        Your email address is unverified.
                        <button type="button" 
                                class="underline text-sm text-yellow-700 hover:text-yellow-900 ml-1" 
                                wire:click.prevent="sendEmailVerification">
                            Click here to re-send the verification email.
                        </button>
                    </p>

                    @if ($this->verificationLinkSent)
                        <p class="mt-2 text-sm text-green-600 font-medium">
                            A new verification link has been sent to your email address.
                        </p>
                    @endif
                </div>
            @endif
        </div>

        {{-- Form Actions --}}
        <div class="flex items-center justify-between pt-6 border-t border-gray-200">
            <div class="flex items-center">
                @if (session('status'))
                    <p class="text-sm text-green-600 font-medium">
                        Profile updated successfully!
                    </p>
                @endif
            </div>
            
            <button type="submit" class="btn-primary" wire:loading.attr="disabled" wire:target="photo">
                <span wire:loading.remove wire:target="updateProfileInformation">Save Changes</span>
                <span wire:loading wire:target="updateProfileInformation">Saving...</span>
            </button>
        </div>
    </form>
</div>
