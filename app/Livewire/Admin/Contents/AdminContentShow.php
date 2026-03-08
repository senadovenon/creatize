<?php

namespace App\Livewire\Admin\Contents;

use App\Models\User;
use Livewire\Component;

class AdminContentShow extends Component
{
    public User $user;

    public function mount(User $user): void
    {
        $this->user = $user->load(['creatorProfile', 'advertiserProfile']);
    }

    public function render()
    {
        return view('livewire.admin.contents.admin-content-show')
            ->layout('layouts.admin.app');
    }
}