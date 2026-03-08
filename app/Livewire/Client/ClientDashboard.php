<?php

namespace App\Livewire\Client;

use App\Models\Campaign;
use App\Models\CampaignApplication;
use App\Models\CreatorProfile;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ClientDashboard extends Component
{
    public ?CreatorProfile $profile = null;

    public int $publishedCampaignsCount = 0;
    public int $myApplicationsCount = 0;
    public int $pendingApplicationsCount = 0;
    public int $acceptedApplicationsCount = 0;

    public function mount(): void
    {
        $user = Auth::user();

        // Ce dashboard est surtout pour creator
        // (si tu veux, on fera un dashboard advertiser séparé ensuite)
        if ($user->role === 'creator') {
            $this->profile = CreatorProfile::where('user_id', $user->id)->first();

            $this->publishedCampaignsCount = Campaign::where('status', 'published')->count();

            $this->myApplicationsCount = CampaignApplication::where('creator_id', $user->id)->count();
            $this->pendingApplicationsCount = CampaignApplication::where('creator_id', $user->id)->where('status', 'pending')->count();
            $this->acceptedApplicationsCount = CampaignApplication::where('creator_id', $user->id)->where('status', 'accepted')->count();
        }
    }

    public function render(): View
    {
        return view('livewire.client.dashboard.client-dashboard')
            ->layout('layouts.client.app', ['title' => 'Dashboard']);
    }
}