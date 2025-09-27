<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class AdminLogin extends Component
{
    public $email;
    public $password;

    protected $rules = [
        'email' => 'required|email',
        'password' => 'required',
    ];

    public function login()
    {
        $this->validate();

        // Attempt to authenticate with admin user type check
        if (Auth::attempt(['email' => $this->email, 'password' => $this->password])) {
            // Check if the authenticated user is actually an admin
            if (Auth::user()->user_type !== 'admin') {
                Auth::logout();
                session()->flash('error', 'Unauthorized Login.');
                return;
            }
            
            session()->regenerate();
            session()->flash('message', 'Admin login successful');
            return redirect()->route('admin.dashboard');
        } else {
            session()->flash('error', 'Invalid admin credentials');
        }
    }

    public function render()
    {
        return view('livewire.admin-login')->layout('layouts.guest');
    }
}
