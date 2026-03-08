<?php

namespace App\Livewire\Client\Campaigns\Advertiser;

use App\Models\Campaign;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Create extends Component
{
    public string $title = '';
    public string $description = '';
    public ?string $platform = null;
    public ?string $country = null;
    public ?int $budget = null;
    public ?int $min_followers = null;
    public ?string $deadline = null;

    public function mount(): void
    {
        abort_if(Auth::user()->role !== 'advertiser', 403);
    }

    public function save(): void
    {
        $data = $this->validate([
            'title' => ['required', 'string', 'min:3', 'max:255'],
            'description' => ['required', 'string', 'min:10', 'max:5000'],
            'platform' => ['nullable', 'string', 'max:50'],
            'country' => ['nullable', 'string', 'max:100'],
            'budget' => ['nullable', 'integer', 'min:0'],
            'min_followers' => ['nullable', 'integer', 'min:0'],
            'deadline' => ['nullable', 'date'],
        ]);

        $data['advertiser_id'] = Auth::id();
        $data['status'] = 'draft';

        Campaign::create($data);

        session()->flash('success', 'Campagne créée (brouillon).');
        $this->redirectRoute('client.campaigns.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.client.campaigns.advertiser.create')
            ->layout('layouts.client.app', ['title' => 'Créer une campagne']);
    }
}