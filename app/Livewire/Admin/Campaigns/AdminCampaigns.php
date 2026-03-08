<?php

namespace App\Livewire\Admin\Campaigns;

use App\Models\Campaign;
use Livewire\Component;

class AdminCampaigns extends Component
{
    public $statusFilter = '';

    public function render()
    {
        $query = Campaign::query()->with('advertiser');

        if ($this->statusFilter !== '') {
            $query->where('status', $this->statusFilter);
        }

        $campaigns = $query->latest()->get();

        return view('livewire.admin.campaigns.admin-campaigns', [
            'campaigns' => $campaigns
        ])->layout('layouts.admin.app');
    }

    public function publishCampaign($id)
    {
        $campaign = Campaign::findOrFail($id);
        $campaign->status = 'published';
        $campaign->save();
    }

    public function closeCampaign($id)
    {
        $campaign = Campaign::findOrFail($id);
        $campaign->status = 'closed';
        $campaign->save();
    }

    public function draftCampaign($id)
    {
        $campaign = Campaign::findOrFail($id);
        $campaign->status = 'draft';
        $campaign->save();
    }
}