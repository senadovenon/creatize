<?php

use Illuminate\Support\Facades\Route;

use App\Livewire\Portal\Home;

Route::get('/', Home::class)->name('portal.home');
