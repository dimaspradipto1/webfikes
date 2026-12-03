<?php

namespace App\Providers;

use App\Models\BahasaSetting;
use App\Models\Contact;
use App\Models\Layanan;
use App\Models\LoginSetting;
use App\Models\NavbarSetting;
use App\Models\PmbSetting;
use App\Models\Publikasi;
use App\Models\ThemeSetting;
use App\Models\Topbar;
use Carbon\Carbon;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Carbon::setLocale('id');
        if (app()->environment('production')) {
            URL::forceScheme('https');
        }

        View::composer('*', function ($view) {
            try {
                $contact = Contact::latest('id')->first();
            } catch (\Throwable $e) {
                $contact = null;
            }

            try {
                $pmbSetting = PmbSetting::first();
            } catch (\Throwable $e) {
                $pmbSetting = null;
            }

            try {
                $navProdis = Layanan::where('aktif', true)->orderBy('urutan')->get();
            } catch (\Throwable $e) {
                $navProdis = collect();
            }

            try {
                $navPublikasis = Publikasi::where('aktif', true)->orderBy('urutan')->get();
            } catch (\Throwable $e) {
                $navPublikasis = collect();
            }

            try {
                $topbarSetting = Topbar::where('is_active', true)->latest('id')->first();
            } catch (\Throwable $e) {
                $topbarSetting = null;
            }

            $cleanWa = '';
            $waSource = $topbarSetting?->telepon ?? $contact?->no_wa ?? '';
            if (! empty($waSource)) {
                $cleanWa = preg_replace('/[^0-9]/', '', $waSource);
                if (strpos($cleanWa, '08') === 0) {
                    $cleanWa = '628'.substr($cleanWa, 2);
                }
            }

            try {
                $bahasaList = BahasaSetting::where('is_active', true)->orderBy('urutan')->get();
                $defaultBahasa = $bahasaList->firstWhere('is_default', true) ?? $bahasaList->first();
            } catch (\Throwable $e) {
                $bahasaList = collect();
                $defaultBahasa = null;
            }

            try {
                $themeSetting = ThemeSetting::current();
            } catch (\Throwable $e) {
                $themeSetting = new ThemeSetting(ThemeSetting::defaultAttributes());
            }

            try {
                $loginSetting = LoginSetting::current();
            } catch (\Throwable $e) {
                $loginSetting = new LoginSetting(LoginSetting::defaultAttributes());
            }

            try {
                $navbarSetting = NavbarSetting::current();
            } catch (\Throwable $e) {
                $navbarSetting = new NavbarSetting(NavbarSetting::defaultAttributes());
            }

            $view->with([
                'contact' => $contact,
                'cleanWa' => $cleanWa,
                'pmbSetting' => $pmbSetting,
                'navProdis' => $navProdis,
                'navPublikasis' => $navPublikasis,
                'topbarSetting' => $topbarSetting,
                'bahasaList' => $bahasaList,
                'defaultBahasa' => $defaultBahasa,
                'themeSetting' => $themeSetting,
                'loginSetting' => $loginSetting,
                'navbarSetting' => $navbarSetting,
            ]);
        });
    }
}
