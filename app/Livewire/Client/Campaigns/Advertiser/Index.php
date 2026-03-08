<?php

namespace App\Livewire\Client\Campaigns\Advertiser;

use App\Models\Campaign;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Index extends Component
{
    public function mount(): void
    {
        abort_if(Auth::user()->role !== 'advertiser', 403);
    }

    public function toggleStatus(int $campaignId): void
    {
        $campaign = Campaign::where('advertiser_id', Auth::id())->findOrFail($campaignId);

        $campaign->status = $campaign->status === 'published' ? 'draft' : 'published';
        $campaign->save();
    }

    public function render()
    {
        $campaigns = Campaign::where('advertiser_id', Auth::id())
            ->latest()
            ->get();

        return view('livewire.client.campaigns.advertiser.index', compact('campaigns'))
            ->layout('layouts.client.app', ['title' => 'Mes campagnes']);
    }
}