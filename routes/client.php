<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Auth\Client\ClientLogin;
use App\Livewire\Client\ClientDashboard;
use App\Livewire\Client\Profile\ClientProfile;
use App\Livewire\Client\Campaigns\Advertiser\Index;
use App\Livewire\Client\Campaigns\Advertiser\Create;
use App\Livewire\Client\Campaigns\Advertiser\Applications as AdvertiserCampaignApplications;

use App\Livewire\Client\Campaigns\Creator\Browse;
use App\Livewire\Client\Campaigns\Creator\Show;
use App\Livewire\Client\Campaigns\Creator\MyApplications ;
use App\Livewire\Auth\Client\ClientRegister ;




Route::prefix('client')->name('client.')->group(function () {

    Route::middleware('client.guest')->group(function () {
        Route::get('/login', ClientLogin::class)->name('login');
        Route::get('/register', ClientRegister::class)->name('register');

    });

    Route::middleware('client.auth')->group(function () {
        Route::get('/dashboard', ClientDashboard::class)->name('dashboard');

        Route::post('/logout', function () {
            auth()->logout();
            request()->session()->invalidate();
            request()->session()->regenerateToken();
            return redirect()->route('client.login');
        })->name('logout');

        Route::get('/profile', ClientProfile::class)->name('profile');

        // ADVERTISER
        Route::get('/campaigns', Index::class)->name('campaigns.index');
        Route::get('/campaigns/create', Create::class)->name('campaigns.create');
        Route::get('/campaigns/{campaign}/applications', AdvertiserCampaignApplications::class)->name('campaigns.applications');

        // CREATOR
        Route::get('/browse', Browse::class)->name('browse');
        Route::get('/browse/{campaign}', Show::class)->name('browse.show');
        Route::get('/my-applications', MyApplications::class)->name('applications.mine');
    });
});
