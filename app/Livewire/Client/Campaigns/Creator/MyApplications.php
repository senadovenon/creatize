<?php

namespace App\Livewire\Client\Campaigns\Creator;

use App\Models\CampaignApplication;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class MyApplications extends Component
{
    public function mount(): void
    {
        abort_if(Auth::user()->role !== 'creator', 403);
    }

    public function render()
    {
        $applications = CampaignApplication::with('campaign')
            ->where('creator_id', Auth::id())
            ->latest()
            ->get();

        return view('livewire.client.campaigns.creator.my-applications', compact('applications'))
            ->layout('layouts.client.app', ['title' => 'Mes candidatures']);
    }
}