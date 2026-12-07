<?php

namespace App\Providers;

use App\Models\Loan;
use App\Models\Payment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Format tanggal berbahasa Indonesia (mis. "Rabu, 02 Desember 2026")
        Carbon::setLocale(config('app.locale', 'id'));

        // Pagination memakai tampilan Bootstrap 5
        Paginator::useBootstrapFive();

        // Directive Blade: @rupiah(150000) -> Rp 150.000
        Blade::directive('rupiah', function ($expression) {
            return "<?php echo 'Rp ' . number_format((float) ($expression), 0, ',', '.'); ?>";
        });

        /*
         * View composer: jumlah data yang menunggu verifikasi,
         * ditampilkan sebagai badge di menu admin.
         */
        View::composer('layouts.app', function ($view) {
            if (! auth()->user()?->isAdmin()) {
                return;
            }

            $view->with('pendingCounts', [
                'members'  => User::where('role', 'anggota')->where('status', 'pending')->count(),
                'loans'    => Loan::where('status', 'pending')->count(),
                'payments' => Payment::where('status', 'pending')->count(),
            ]);
        });
    }
}
