<?php

namespace App\Livewire\Admin\Dashboard;

use Illuminate\Contracts\View\View;
use Livewire\Component;
use App\Models\User;
use App\Models\Transaction;

class AdminDashboard extends Component
{
    public int $usersCount = 0;
    public int $activeUsersCount = 0;
    public int $pendingUsersCount = 0;

    public int $creatorsCount = 0;
    public int $activeCreatorsCount = 0;
    public int $pendingCreatorsCount = 0;

    public int $advertisersCount = 0;
    public int $activeAdvertisersCount = 0;
    public int $pendingAdvertisersCount = 0;

    public int $transactionsCount = 0;

    public function mount(): void
    {
        $this->usersCount = User::count();
        $this->activeUsersCount = User::where('is_active', true)->count();
        $this->pendingUsersCount = User::where('approval_status', 'pending')->count();

        $this->creatorsCount = User::where('role', 'creator')->count();
        $this->activeCreatorsCount = User::where('role', 'creator')
            ->where('is_active', true)
            ->count();
        $this->pendingCreatorsCount = User::where('role', 'creator')
            ->where('approval_status', 'pending')
            ->count();

        $this->advertisersCount = User::where('role', 'advertiser')->count();
        $this->activeAdvertisersCount = User::where('role', 'advertiser')
            ->where('is_active', true)
            ->count();
        $this->pendingAdvertisersCount = User::where('role', 'advertiser')
            ->where('approval_status', 'pending')
            ->count();

        try {
            $this->transactionsCount = Transaction::count();
        } catch (\Throwable $e) {
            $this->transactionsCount = 0;
        }
    }

    public function render(): View
    {
        return view('livewire.admin.dashboard.admin-dashboard')
            ->layout('layouts.admin.app');
    }
}