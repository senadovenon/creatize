<?php

namespace App\Livewire\Client\Campaigns\Advertiser;

use App\Models\Campaign;
use App\Models\CampaignApplication;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Applications extends Component
{
    public Campaign $campaign;

    public function mount(Campaign $campaign): void
    {
        abort_if(Auth::user()->role !== 'advertiser', 403);
        abort_if($campaign->advertiser_id !== Auth::id(), 403);

        $this->campaign = $campaign;
    }

    public function setStatus(int $applicationId, string $status): void
    {
        abort_unless(in_array($status, ['pending','accepted','rejected'], true), 400);

        $app = CampaignApplication::where('campaign_id', $this->campaign->id)->findOrFail($applicationId);
        $app->status = $status;
        $app->save();
    }

    public function render()
    {
        $applications = CampaignApplication::with('creator')
            ->where('campaign_id', $this->campaign->id)
            ->latest()
            ->get();

        return view('livewire.client.campaigns.advertiser.applications', compact('applications'))
            ->layout('layouts.client.app', ['title' => 'Candidatures']);
    }
}