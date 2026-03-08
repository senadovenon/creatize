<?php

namespace App\Livewire\Admin\Contents;

use App\Models\User;
use Livewire\Component;

class AdminContents extends Component
{
    public string $typeFilter = '';

    public function render()
    {
        $query = User::query()
            ->with(['creatorProfile', 'advertiserProfile'])
            ->whereIn('role', ['creator', 'advertiser']);

        if ($this->typeFilter !== '') {
            $query->where('role', $this->typeFilter);
        }

        $users = $query->latest()->get();

        return view('livewire.admin.contents.admin-contents', [
            'users' => $users
        ])->layout('layouts.admin.app');
    }
}