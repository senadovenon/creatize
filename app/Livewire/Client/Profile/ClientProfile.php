<?php

namespace App\Livewire\Client\Profile;

use App\Models\AdvertiserProfile;
use App\Models\Category;
use App\Models\CreatorProfile;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ClientProfile extends Component
{
    public string $role = '';

    public string $country = '';

    // Creator (noms alignés sur le blade actuel)
    public string $username = '';
    public string $platform = '';
    public string $channel_url = '';
    public int $followers = 0;
    public string $bio = '';

    // Advertiser
    public string $company_name = '';
    public string $website = '';
    public string $description = '';

    // Référentiels consommés par le blade
    public array $countries = [];
    public array $platforms = [];

    // Paramètres généraux (chargés pour usage futur sans casser la vue)
    public string $site_name = 'Creatize';
    public string $admin_email = '';
    public string $site_logo = '';
    public string $welcome_text = '';
    public string $registration_status = 'open';
    public bool $account_approval_required = true;
    public bool $email_notifications_enabled = true;
    public string $platform_commission = '0';
    public string $transaction_currency = 'XOF';
    public string $minimum_transaction_amount = '0';
    public string $max_image_size = '2048';
    public string $allowed_image_formats = 'jpg,jpeg,png,webp';
    public string $seo_title = '';
    public string $seo_description = '';

    public function mount(): void
    {
        $user = Auth::user();

        $this->role = (string) $user->role;

        $this->loadGeneralSettings();
        $this->loadCategories();
        $this->loadProfileData($user->id, $user->role);
    }

    protected function loadGeneralSettings(): void
    {
        $this->site_name = (string) Setting::getValue('site_name', 'Creatize');
        $this->admin_email = (string) Setting::getValue('admin_email', '');
        $this->site_logo = (string) Setting::getValue('site_logo', '');
        $this->welcome_text = (string) Setting::getValue('welcome_text', '');

        $this->registration_status = (string) Setting::getValue('registration_status', 'open');
        $this->account_approval_required = Setting::getValue('account_approval_required', '1') == '1';
        $this->email_notifications_enabled = Setting::getValue('email_notifications_enabled', '1') == '1';

        $this->platform_commission = (string) Setting::getValue('platform_commission', '0');
        $this->transaction_currency = (string) Setting::getValue('transaction_currency', 'XOF');
        $this->minimum_transaction_amount = (string) Setting::getValue('minimum_transaction_amount', '0');

        $this->max_image_size = (string) Setting::getValue('max_image_size', '2048');
        $this->allowed_image_formats = (string) Setting::getValue('allowed_image_formats', 'jpg,jpeg,png,webp');

        $this->seo_title = (string) Setting::getValue('seo_title', '');
        $this->seo_description = (string) Setting::getValue('seo_description', '');
    }

    protected function loadCategories(): void
    {
        $this->countries = Category::query()
            ->where('type', 'country_zone')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->pluck('name')
            ->toArray();

        $this->platforms = Category::query()
            ->where('type', 'platform')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->pluck('name')
            ->toArray();

        if (empty($this->countries)) {
            $this->countries = [
                'Bénin',
                'Burkina Faso',
                'Côte d’Ivoire',
                'Ghana',
                'Guinée',
                'Mali',
                'Niger',
                'Nigeria',
                'Sénégal',
                'Togo',
                'Cameroun',
                'France',
                'Canada',
                'États-Unis',
            ];
        }

        if (empty($this->platforms)) {
            $this->platforms = [
                'YouTube',
                'TikTok',
                'Instagram',
                'Facebook',
            ];
        }
    }

    protected function loadProfileData(int $userId, string $role): void
    {
        if ($role === 'creator') {
            $profile = CreatorProfile::firstOrCreate([
                'user_id' => $userId,
            ]);

            $this->country = (string) ($profile->country ?? '');
            $this->username = (string) (
                $profile->username
                ?? $profile->public_name
                ?? ''
            );
            $this->platform = (string) ($profile->platform ?? '');
            $this->channel_url = (string) ($profile->channel_url ?? '');
            $this->followers = (int) (
                $profile->followers
                ?? $profile->followers_count
                ?? 0
            );
            $this->bio = (string) ($profile->bio ?? '');

            return;
        }

        $profile = AdvertiserProfile::firstOrCreate([
            'user_id' => $userId,
        ]);

        $this->country = (string) ($profile->country ?? '');
        $this->company_name = (string) ($profile->company_name ?? '');
        $this->website = (string) ($profile->website ?? '');
        $this->description = (string) ($profile->description ?? '');
    }

    public function save(): void
    {
        $user = Auth::user();

        if ($user->role === 'creator') {
            $data = $this->validate([
                'country' => ['required', 'string', 'max:100'],
                'username' => ['required', 'string', 'max:150'],
                'platform' => ['required', 'string', 'max:100'],
                'channel_url' => ['nullable', 'string', 'max:255'],
                'followers' => ['nullable', 'integer', 'min:0'],
                'bio' => ['nullable', 'string', 'max:1000'],
            ]);

            CreatorProfile::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'country' => $data['country'],
                    'username' => $data['username'],
                    'public_name' => $data['username'],
                    'platform' => $data['platform'],
                    'channel_url' => $data['channel_url'],
                    'followers' => $data['followers'] ?? 0,
                    'followers_count' => $data['followers'] ?? 0,
                    'bio' => $data['bio'] ?? '',
                ]
            );
        } else {
            $data = $this->validate([
                'country' => ['required', 'string', 'max:100'],
                'company_name' => ['required', 'string', 'max:200'],
                'website' => ['nullable', 'string', 'max:255'],
                'description' => ['nullable', 'string', 'max:1000'],
            ]);

            AdvertiserProfile::updateOrCreate(
                ['user_id' => $user->id],
                $data
            );
        }

        session()->flash('success', 'Profil mis à jour avec succès.');
    }

    public function cancel(): void
    {
        $user = Auth::user();

        $this->loadGeneralSettings();
        $this->loadCategories();
        $this->loadProfileData($user->id, $user->role);
    }

    public function render()
    {
        return view('livewire.client.profile.client-profile')
            ->layout('layouts.client.app', [
                'title' => 'Mon profil',
            ]);
    }
}