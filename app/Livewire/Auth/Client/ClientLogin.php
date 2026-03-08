<?php

namespace App\Livewire\Auth\Client;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ClientLogin extends Component
{
    public string $email = '';
    public string $password = '';
    public bool $remember = false;

    public function login(): void
    {
        $this->resetErrorBag();

        $credentials = $this->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $this->remember)) {
            $this->addError('email', 'Identifiants incorrects.');
            return;
        }

        request()->session()->regenerate();

        $user = Auth::user();

        // ✅ Client = creator ou advertiser
        if (! in_array($user->role, ['creator', 'advertiser'], true)) {
            Auth::logout();
            request()->session()->invalidate();
            request()->session()->regenerateToken();

            $this->addError('email', 'Accès refusé à l’espace client.');
            return;
        }

        // ✅ Livewire v3 redirect
        $this->redirectRoute('client.dashboard', navigate: true);
    }

    public function render()
    {
        return view('livewire.client.auth.client-login')
            ->layout('layouts.client.guest', ['title' => 'Connexion Client']);
    }
}