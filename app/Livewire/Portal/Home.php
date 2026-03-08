<?php

namespace App\Livewire\Portal;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Home extends Component
{
    public function mount(): void
    {
        // Si connecté, on redirige selon le rôle
        if (Auth::check()) {
            $role = Auth::user()->role;

            if ($role === 'admin') {
                $this->redirectRoute('admin.dashboard', navigate: true);
                return;
            }

            if (in_array($role, ['creator', 'advertiser'], true)) {
                $this->redirectRoute('client.dashboard', navigate: true);
                return;
            }
        }
    }

    public function render()
    {
        return view('livewire.portal.home')
            ->layout('layouts.portal.portal', ['title' => 'Creatize']);
    }
}