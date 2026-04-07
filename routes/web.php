<?php

use App\Livewire\AddProduct;
use App\Livewire\CompanyPage;
use App\Livewire\Dashboard;
use App\Livewire\EditProduct;
use App\Livewire\HistoryPage;
use App\Livewire\ItemSale;
use App\Livewire\ProductPage;
use App\Livewire\RecieptPage;
use App\Livewire\SalePage;
use App\Livewire\SettingPage;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use Livewire\Volt\Volt;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware(['auth'])->group(function () {
    Route::get('dashboard', Dashboard::class)->name('dashboard');
    Route::get('products', ProductPage::class)->name('products');
    Route::get('additem', AddProduct::class)->name('additem');
    Route::get('editproduct/{id}', EditProduct::class)->name('editproduct');
    Route::get('salepage', SalePage::class)->name('salepage');
    Route::get('settingpage', SettingPage::class)->name('settingpage');
    Route::get('companypage', CompanyPage::class)->name('companypage');
    Route::get('historypage', HistoryPage::class)->name('historypage');
    Route::get('itemsale', ItemSale::class)->name('itemsale');
    Route::get('receipt/{id}', RecieptPage::class)->name('receipt');
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('profile.edit');
    Volt::route('settings/password', 'settings.password')->name('user-password.edit');
    Volt::route('settings/appearance', 'settings.appearance')->name('appearance.edit');

    Volt::route('settings/two-factor', 'settings.two-factor')
        ->middleware(
            when(
                Features::canManageTwoFactorAuthentication()
                    && Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword'),
                ['password.confirm'],
                [],
            ),
        )
        ->name('two-factor.show');
});
