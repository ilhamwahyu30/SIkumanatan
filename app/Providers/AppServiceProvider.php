<?php

namespace App\Providers;

use App\Models\SuratBelumMenikah;
use App\Models\SuratSudahMenikah;
use App\Models\SuratBerdomisiliDiri;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\SuratTidakMampu;
use App\Models\SuratKematian;
use Illuminate\Pagination\Paginator;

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
        Paginator::useBootstrapFive();
        require_once app_path('Helpers/GeneralHelper.php');

        // View composer untuk inject notif badge jumlah surat menunggu verifikasi
        View::composer('admin.partials.sidebar', function ($view) {
            $pendingTidakMampu = SuratTidakMampu::where('status', 'Menunggu Verifikasi')->count();
            $pendingDomisili   = SuratBerdomisiliDiri::where('status', 'Menunggu Verifikasi')->count();
            $pendingKematian   = SuratKematian::where('status', 'Menunggu Verifikasi')->count();
            $pendingBelumMenikah   = SuratBelumMenikah::where('status', 'Menunggu Verifikasi')->count();
            $pendingSudahMenikah   = SuratSudahMenikah::where('status', 'Menunggu Verifikasi')->count();

            $view->with([
                'pendingTidakMampu' => $pendingTidakMampu,
                'pendingDomisili'   => $pendingDomisili,
                'pendingKematian'   => $pendingKematian,
                'pendingBelumMenikah'   => $pendingBelumMenikah,
                'pendingSudahMenikah'   => $pendingSudahMenikah,
            ]);
        });
    }
}
