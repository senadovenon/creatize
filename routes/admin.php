<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Auth\Admin\AdminLogin;
use App\Livewire\Admin\Dashboard\AdminDashboard;
use App\Livewire\Admin\Users\AdminUsers;
use App\Livewire\Admin\Campaigns\AdminCampaigns;
use App\Livewire\Admin\Campaigns\AdminCampaignShow;
use App\Livewire\Admin\Campaigns\AdminCampaignApplications;
use App\Livewire\Admin\Contents\AdminContents;
use App\Livewire\Admin\Contents\AdminContentShow;
use App\Livewire\Admin\Categories\AdminCategories;
use App\Livewire\Admin\Settings\AdminSettings;

Route::get('/contents', AdminContents::class)->name('contents');

Route::prefix('admin')->name('admin.')->group(function () {

    // Guest admin
    Route::middleware('guest')->group(function () {
        Route::get('/login', AdminLogin::class)->name('login');
    });

    // Espace admin (connecté)
    Route::middleware(['auth', 'is_admin'])->group(function () {
        Route::get('/dashboard', AdminDashboard::class)->name('dashboard');

        Route::post('/logout', function () {
            auth()->logout();
            request()->session()->invalidate();
            request()->session()->regenerateToken();
            return redirect()->route('admin.login');
        })->name('logout');

        Route::get('/users', AdminUsers::class)->name('users');

        Route::get('/campaigns', AdminCampaigns::class)->name('campaigns');

        Route::get('/campaigns/{campaign}', AdminCampaignShow::class)->name('campaigns.show');
        Route::get('/campaigns/{campaign}/applications', AdminCampaignApplications::class)->name('campaigns.applications');

        Route::get('/contents', AdminContents::class)->name('contents');
        Route::get('/contents/{user}', AdminContentShow::class)->name('contents.show');

        Route::get('/categories', AdminCategories::class)->name('categories');

        Route::get('/settings', AdminSettings::class)->name('settings');
    });
});
