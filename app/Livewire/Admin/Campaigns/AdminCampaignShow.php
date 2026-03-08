<?php

namespace App\Livewire\Admin\Campaigns;

use App\Models\Campaign;
use Livewire\Component;

class AdminCampaignShow extends Component
{
    public Campaign $campaign;

    public function mount(Campaign $campaign): void
    {
        $this->campaign = $campaign->load('advertiser');
    }

    public function render()
    {
        return view('livewire.admin.campaigns.admin-campaign-show')
            ->layout('layouts.admin.app');
    }
}