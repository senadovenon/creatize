<?php

namespace App\Livewire\Client\Campaigns\Creator;

use App\Models\Campaign;
use App\Models\CampaignApplication;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Show extends Component
{
    public Campaign $campaign;

    public ?string $message = null;

    public function mount(Campaign $campaign): void
    {
        abort_if(Auth::user()->role !== 'creator', 403);

        // creator voit seulement les campagnes publiées
        abort_if($campaign->status !== 'published', 404);

        $this->campaign = $campaign;
    }

    public function apply(): void
    {
        $this->validate([
            'message' => ['nullable', 'string', 'max:2000'],
        ]);

        CampaignApplication::updateOrCreate(
            [
                'campaign_id' => $this->campaign->id,
                'creator_id' => Auth::id(),
            ],
            [
                'message' => $this->message,
                'status' => 'pending',
            ]
        );

        session()->flash('success', 'Candidature envoyée ✅');
    }

    public function render()
    {
        $alreadyApplied = CampaignApplication::where('campaign_id', $this->campaign->id)
            ->where('creator_id', Auth::id())
            ->exists();

        return view('livewire.client.campaigns.creator.show', compact('alreadyApplied'))
            ->layout('layouts.client.app', ['title' => 'Détails campagne']);
    }
}