<?php

namespace App\Livewire;

use App\Models\Admin;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class AdminSettings extends Component
{
    public $admin;
    public $name = '';
    public $email = '';
    public $current_password = '';
    public $new_password = '';
    public $new_password_confirmation = '';
    
    public $activeTab = 'profile';

    public function mount()
    {
        $this->admin = Auth::guard('admin')->user();
        $this->name = $this->admin->name;
        $this->email = $this->admin->email;
    }

    public function setActiveTab($tab)
    {
        $this->activeTab = $tab;
        $this->resetValidation();
        $this->resetPasswordFields();
    }

    public function updateProfile()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:admins,email,' . $this->admin->id,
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

    public function render()
    {
        return view('livewire.admin-settings')->layout('components.layouts.admin');
    }
}
