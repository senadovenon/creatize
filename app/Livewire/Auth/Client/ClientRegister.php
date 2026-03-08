<?php

namespace App\Livewire\Auth\Client;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class ClientRegister extends Component
{
    public $name = '';
    public $email = '';
    public $password = '';
    public $password_confirmation = '';
    public $role = '';

    public function register()
    {
        $this->validate([
            'name' => 'required|min:3',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
            'role' => 'required|in:creator,advertiser',
        ]);

        User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
            'role' => $this->role,
            'is_active' => true,
            'approval_status' => 'pending'
        ]);

        session()->flash(
            'success',
            'Votre demande de compte a été envoyée. Un administrateur doit valider votre accès.'
        );

        $this->reset();
    }

    public function render()
    {
        return view('livewire.client.auth.client-register')
            ->layout('layouts.client.guest', [
                'title' => 'Inscription'
            ]);
    }
}
