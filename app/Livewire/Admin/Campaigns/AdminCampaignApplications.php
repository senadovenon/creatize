<?php

namespace App\Livewire\Admin\Campaigns;

use App\Models\Campaign;
use App\Models\CampaignApplication;
use Livewire\Component;

class AdminCampaignApplications extends Component
{
    public Campaign $campaign;

    public function mount(Campaign $campaign): void
    {
        $this->campaign = $campaign->load('advertiser');
    }

    public function setStatus(int $applicationId, string $status): void
    {
        if (!in_array($status, ['pending', 'accepted', 'rejected'], true)) {
            return;
        }

        $application = CampaignApplication::where('campaign_id', $this->campaign->id)
            ->findOrFail($applicationId);

        $application->status = $status;
        $application->save();
    }

    public function render()
    {
        $applications = CampaignApplication::with(['creator', 'campaign'])
            ->where('campaign_id', $this->campaign->id)
            ->latest()
            ->get();

        return view('livewire.admin.campaigns.admin-campaign-applications', [
            'applications' => $applications
        ])->layout('layouts.admin.app');
    }
}