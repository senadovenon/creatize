<?php

namespace App\Livewire\Auth\Admin;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class AdminLogin extends Component
{
    public string $email = '';
    public string $password = '';
    public bool $remember = false;

    public function login(): void
    {
        $this->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (!Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            $this->addError('email', 'Identifiants incorrects.');
            return;
        }

        request()->session()->regenerate();

        // ✅ ici on ne gère pas les rôles, juste connexion OK -> dashboard admin
        $this->redirectRoute('admin.dashboard', navigate: true);
    }

    public function render(): View
    {
        return view('livewire.admin.auth.admin-login')
            ->layout('layouts.admin.guest');
    }
}