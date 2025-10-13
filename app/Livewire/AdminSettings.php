<?php

namespace App\Livewire;

use App\Models\Admin;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Laravel\Fortify\Contracts\TwoFactorAuthenticationProvider;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;

class AdminSettings extends Component
{
    public $admin;
    public $name = '';
    public $email = '';
    public $current_password = '';
    public $new_password = '';
    public $new_password_confirmation = '';
    
    // 2FA properties
    public $showingQrCode = false;
    public $showingConfirmation = false;
    public $showingRecoveryCodes = false;
    public $twoFactorCode = '';
    public $twoFactorPassword = '';
    
    public $activeTab = 'profile';

    public function mount()
    {
        $this->admin = Auth::guard('admin')->user();
        $this->name = $this->admin->name;
        $this->email = $this->admin->email;
        
        // Check if 2FA was just enabled (has secret but not confirmed)
        if ($this->admin->two_factor_secret && !$this->admin->two_factor_confirmed_at) {
            $this->showingQrCode = true;
            $this->showingConfirmation = true;
            $this->activeTab = 'security'; // Auto-switch to security tab
        }
    }

    public function setActiveTab($tab)
    {
        $this->activeTab = $tab;
        $this->resetValidation();
        $this->resetPasswordFields();
        
        // Reset 2FA state when switching tabs
        if ($tab !== 'security') {
            $this->updateTwoFactorState();
            $this->twoFactorPassword = '';
            $this->twoFactorCode = '';
        }
    }

    public function updateProfile()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $this->admin->id,
        ]);

        $this->admin->update([
            'name' => $this->name,
            'email' => $this->email,
        ]);

        session()->flash('profile_message', 'Profile updated successfully!');
    }

    public function updatePassword()
    {
        $this->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|confirmed',
            'new_password_confirmation' => 'required',
        ]);

        if (!Hash::check($this->current_password, $this->admin->password)) {
            $this->addError('current_password', 'Current password is incorrect.');
            return;
        }

        $this->admin->update([
            'password' => Hash::make($this->new_password),
        ]);

        $this->resetPasswordFields();
        session()->flash('password_message', 'Password updated successfully!');
    }

    private function resetPasswordFields()
    {
        $this->current_password = '';
        $this->new_password = '';
        $this->new_password_confirmation = '';
    }

    // Two-Factor Authentication Methods
    public function enableTwoFactorAuthentication()
    {
        try {
            $this->validate(['twoFactorPassword' => 'required']);

            if (!Hash::check($this->twoFactorPassword, $this->admin->password)) {
                $this->addError('twoFactorPassword', 'The password is incorrect.');
                return;
            }

            // Generate secret and recovery codes
            $secret = app(TwoFactorAuthenticationProvider::class)->generateSecretKey();
            $recoveryCodes = $this->generateRecoveryCodes();

            $this->admin->forceFill([
                'two_factor_secret' => encrypt($secret),
                'two_factor_recovery_codes' => encrypt(json_encode($recoveryCodes)),
            ])->save();

            // Refresh the admin instance to get updated data
            $this->admin = $this->admin->fresh();

            $this->showingQrCode = true;
            $this->showingConfirmation = true;
            $this->twoFactorPassword = '';

            session()->flash('twofa_message', '2FA setup initiated. Please scan the QR code.');
        } catch (\Exception $e) {
            \Log::error('2FA Enable Error: ' . $e->getMessage());
            $this->addError('twoFactorPassword', 'An error occurred while enabling 2FA: ' . $e->getMessage());
        }
    }

    public function confirmTwoFactorAuthentication()
    {
        $this->validate(['twoFactorCode' => 'required|string|size:6']);

        $confirmed = app(TwoFactorAuthenticationProvider::class)->verify(
            decrypt($this->admin->two_factor_secret), $this->twoFactorCode
        );

        if ($confirmed) {
            $this->admin->forceFill([
                'two_factor_confirmed_at' => now(),
            ])->save();

            $this->showingQrCode = false;
            $this->showingConfirmation = false;
            $this->showingRecoveryCodes = true;
            $this->twoFactorCode = '';
            
            session()->flash('twofa_message', 'Two factor authentication has been enabled.');
        } else {
            $this->addError('twoFactorCode', 'The provided two factor authentication code was invalid.');
        }

        $this->updateTwoFactorState();
    }

    public function showRecoveryCodes()
    {
        $this->validate(['twoFactorPassword' => 'required']);

        if (!Hash::check($this->twoFactorPassword, $this->admin->password)) {
            $this->addError('twoFactorPassword', 'The password is incorrect.');
            return;
        }

        $this->showingRecoveryCodes = true;
        $this->twoFactorPassword = '';
    }

    public function regenerateRecoveryCodes()
    {
        $this->admin->forceFill([
            'two_factor_recovery_codes' => encrypt(json_encode($this->generateRecoveryCodes())),
        ])->save();

        $this->showingRecoveryCodes = true;
        
        session()->flash('twofa_message', 'New recovery codes have been generated.');
    }

    public function disableTwoFactorAuthentication()
    {
        $this->validate(['twoFactorPassword' => 'required']);

        if (!Hash::check($this->twoFactorPassword, $this->admin->password)) {
            $this->addError('twoFactorPassword', 'The password is incorrect.');
            return;
        }

        $this->admin->forceFill([
            'two_factor_secret' => null,
            'two_factor_recovery_codes' => null,
            'two_factor_confirmed_at' => null,
        ])->save();

        $this->twoFactorPassword = '';
        $this->updateTwoFactorState();
        
        session()->flash('twofa_message', 'Two factor authentication has been disabled.');
    }

    protected function updateTwoFactorState()
    {
        $this->showingQrCode = false;
        $this->showingConfirmation = false;
        $this->showingRecoveryCodes = false;
    }

    protected function generateRecoveryCodes()
    {
        return collect(range(1, 8))->map(function () {
            return strtoupper(substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 10));
        })->toArray();
    }

    public function getTwoFactorQrCodeSvgProperty()
    {
        if (!$this->admin->two_factor_secret) {
            return '';
        }

        try {
            $svg = (new Writer(
                new ImageRenderer(
                    new RendererStyle(192, 0),
                    new SvgImageBackEnd()
                )
            ))->writeString($this->twoFactorQrCodeUrl());

            return trim(substr($svg, strpos($svg, "\n") + 1));
        } catch (\Exception $e) {
            \Log::error('QR Code generation error: ' . $e->getMessage());
            return '<div class="text-red-500">Error generating QR code</div>';
        }
    }

    protected function twoFactorQrCodeUrl()
    {
        if (!$this->admin->two_factor_secret) {
            return '';
        }

        try {
            return app(TwoFactorAuthenticationProvider::class)->qrCodeUrl(
                config('app.name'),
                $this->admin->email,
                decrypt($this->admin->two_factor_secret)
            );
        } catch (\Exception $e) {
            \Log::error('QR Code URL generation error: ' . $e->getMessage());
            return '';
        }
    }

    public function render()
    {
        return view('livewire.admin-settings');
    }
}
