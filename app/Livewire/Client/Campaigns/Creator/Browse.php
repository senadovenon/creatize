<?php

namespace App\Livewire\Client\Campaigns\Creator;

use App\Models\Campaign;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Browse extends Component
{
    public function mount(): void
    {
        abort_if(Auth::user()->role !== 'creator', 403);
    }

    public function render()
    {
        $campaigns = Campaign::where('status', 'published')
            ->latest()
            ->get();

        return view('livewire.client.campaigns.creator.browse', compact('campaigns'))
            ->layout('layouts.client.app', ['title' => 'Campagnes disponibles']);
    }
}