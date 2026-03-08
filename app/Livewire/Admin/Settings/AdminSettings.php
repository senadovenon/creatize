<?php

namespace App\Livewire\Admin\Settings;

use App\Models\Setting;
use Livewire\Component;
use Livewire\WithFileUploads;

class AdminSettings extends Component
{
    use WithFileUploads;

    public string $site_name = '';
    public string $admin_email = '';
    public $site_logo = null;
    public string $current_logo = '';
    public string $welcome_text = '';

    public string $registration_status = 'open';
    public bool $account_approval_required = true;
    public bool $email_notifications_enabled = true;

    public string $platform_commission = '';
    public string $transaction_currency = 'XOF';
    public string $minimum_transaction_amount = '';

    public string $max_image_size = '';
    public string $allowed_image_formats = '';

    public string $seo_title = '';
    public string $seo_description = '';

    public function mount(): void
    {
        $this->site_name = Setting::getValue('site_name', 'Creatize');
        $this->admin_email = Setting::getValue('admin_email', 'admin@creatize.com');
        $this->current_logo = Setting::getValue('site_logo', '');
        $this->welcome_text = Setting::getValue('welcome_text', '');

        $this->registration_status = Setting::getValue('registration_status', 'open');
        $this->account_approval_required = Setting::getValue('account_approval_required', '1') == '1';
        $this->email_notifications_enabled = Setting::getValue('email_notifications_enabled', '1') == '1';

        $this->platform_commission = Setting::getValue('platform_commission', '10');
        $this->transaction_currency = Setting::getValue('transaction_currency', 'XOF');
        $this->minimum_transaction_amount = Setting::getValue('minimum_transaction_amount', '5000');

        $this->max_image_size = Setting::getValue('max_image_size', '2048');
        $this->allowed_image_formats = Setting::getValue('allowed_image_formats', 'jpg,jpeg,png,webp');

        $this->seo_title = Setting::getValue('seo_title', '');
        $this->seo_description = Setting::getValue('seo_description', '');
    }

    public function save(): void
    {
        $this->validate([
            'site_name' => ['required', 'string', 'max:255'],
            'admin_email' => ['required', 'email', 'max:255'],
            'welcome_text' => ['nullable', 'string'],
            'registration_status' => ['required', 'in:open,closed'],
            'platform_commission' => ['required', 'numeric', 'min:0'],
            'transaction_currency' => ['required', 'string', 'max:10'],
            'minimum_transaction_amount' => ['required', 'numeric', 'min:0'],
            'max_image_size' => ['required', 'numeric', 'min:1'],
            'allowed_image_formats' => ['required', 'string', 'max:255'],
            'seo_title' => ['nullable', 'string', 'max:255'],
            'seo_description' => ['nullable', 'string', 'max:500'],
            'site_logo' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($this->site_logo) {
            $path = $this->site_logo->store('settings', 'public');
            Setting::setValue('site_logo', $path);
            $this->current_logo = $path;
        }

        Setting::setValue('site_name', $this->site_name);
        Setting::setValue('admin_email', $this->admin_email);
        Setting::setValue('welcome_text', $this->welcome_text);

        Setting::setValue('registration_status', $this->registration_status);
        Setting::setValue('account_approval_required', $this->account_approval_required ? '1' : '0');
        Setting::setValue('email_notifications_enabled', $this->email_notifications_enabled ? '1' : '0');

        Setting::setValue('platform_commission', $this->platform_commission);
        Setting::setValue('transaction_currency', $this->transaction_currency);
        Setting::setValue('minimum_transaction_amount', $this->minimum_transaction_amount);

        Setting::setValue('max_image_size', $this->max_image_size);
        Setting::setValue('allowed_image_formats', $this->allowed_image_formats);

        Setting::setValue('seo_title', $this->seo_title);
        Setting::setValue('seo_description', $this->seo_description);

        session()->flash('success', 'Paramètres mis à jour avec succès.');
    }

    public function render()
    {
        return view('livewire.admin.settings.admin-settings')
            ->layout('layouts.admin.app');
    }
}