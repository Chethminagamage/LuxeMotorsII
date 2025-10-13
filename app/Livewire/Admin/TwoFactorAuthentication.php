<?php

namespace App\Livewire\Admin;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Fortify\Contracts\TwoFactorAuthenticationProvider;
use Livewire\Component;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;

class TwoFactorAuthentication extends Component
{
    public $showingQrCode = false;
    public $showingConfirmation = false;
    public $showingRecoveryCodes = false;
    public $code = '';
    public $password = '';

    protected $rules = [
        'code' => 'required|string|size:6',
        'password' => 'required|string',
    ];

    public function mount()
    {
        $this->updateState();
    }

    public function enableTwoFactorAuthentication()
    {
        $this->validate(['password' => 'required']);

        if (!Hash::check($this->password, Auth::user()->password)) {
            $this->addError('password', 'The password is incorrect.');
            return;
        }

        Auth::user()->forceFill([
            'two_factor_secret' => encrypt(app(TwoFactorAuthenticationProvider::class)->generateSecretKey()),
            'two_factor_recovery_codes' => encrypt(json_encode($this->generateRecoveryCodes())),
        ])->save();

        $this->showingQrCode = true;
        $this->showingConfirmation = true;
        $this->password = '';
    }

    public function confirmTwoFactorAuthentication()
    {
        $this->validate(['code' => 'required|string|size:6']);

        $confirmed = app(TwoFactorAuthenticationProvider::class)->verify(
            decrypt(Auth::user()->two_factor_secret), $this->code
        );

        if ($confirmed) {
            Auth::user()->forceFill([
                'two_factor_confirmed_at' => now(),
            ])->save();

            $this->showingQrCode = false;
            $this->showingConfirmation = false;
            $this->showingRecoveryCodes = true;
            $this->code = '';
            
            session()->flash('status', 'Two factor authentication has been enabled.');
        } else {
            $this->addError('code', 'The provided two factor authentication code was invalid.');
        }

        $this->updateState();
    }

    public function showRecoveryCodes()
    {
        $this->validate(['password' => 'required']);

        if (!Hash::check($this->password, Auth::user()->password)) {
            $this->addError('password', 'The password is incorrect.');
            return;
        }

        $this->showingRecoveryCodes = true;
        $this->password = '';
    }

    public function regenerateRecoveryCodes()
    {
        Auth::user()->forceFill([
            'two_factor_recovery_codes' => encrypt(json_encode($this->generateRecoveryCodes())),
        ])->save();

        $this->showingRecoveryCodes = true;
        
        session()->flash('status', 'New recovery codes have been generated.');
    }

    public function disableTwoFactorAuthentication()
    {
        $this->validate(['password' => 'required']);

        if (!Hash::check($this->password, Auth::user()->password)) {
            $this->addError('password', 'The password is incorrect.');
            return;
        }

        Auth::user()->forceFill([
            'two_factor_secret' => null,
            'two_factor_recovery_codes' => null,
            'two_factor_confirmed_at' => null,
        ])->save();

        $this->password = '';
        $this->updateState();
        
        session()->flash('status', 'Two factor authentication has been disabled.');
    }

    protected function updateState()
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
        $svg = (new Writer(
            new ImageRenderer(
                new RendererStyle(192, 0),
                new SvgImageBackEnd()
            )
        ))->writeString($this->twoFactorQrCodeUrl());

        return trim(substr($svg, strpos($svg, "\n") + 1));
    }

    protected function twoFactorQrCodeUrl()
    {
        return app(TwoFactorAuthenticationProvider::class)->qrCodeUrl(
            config('app.name'),
            Auth::user()->email,
            decrypt(Auth::user()->two_factor_secret)
        );
    }

    public function render()
    {
        return view('livewire.admin.two-factor-authentication');
    }
}
