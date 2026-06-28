<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
// Tiga baris ini WAJIB ditambahkan untuk fitur Google Analytics
use Illuminate\Support\Facades\Cache;
use Spatie\Analytics\Facades\Analytics;
use Spatie\Analytics\Period;
use Carbon\Carbon;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // PERBAIKAN: Hanya paksa HTTPS jika di Production (Hosting Asli)
        if (app()->environment('production')) {
            URL::forceScheme('https');
        }

        // 1. COMPOSER LAMA UNTUK ADMIN (Tidak diubah)
        View::composer('admin.layouts.app', function ($view) {
            $archives = DB::table('news')
                ->selectRaw('YEAR(created_at) as year, MONTH(created_at) as month, COUNT(*) as count')
                ->groupBy('year', 'month')
                ->orderBy('year', 'desc')
                ->orderBy('month', 'desc')
                ->get();

            $view->with('archives', $archives);
        });

        // 2. COMPOSER BARU UNTUK STATISTIK PENGUNJUNG DI FOOTER
        View::composer('*', function ($view) {
            
            // Simpan data di cache selama 120 detik (2 menit) agar tidak spam API Google
            $stats = Cache::remember('visitor_stats', 120, function () {
                // Jangan panggil API Google Analytics saat mode development (lokal) agar tidak lemot/hang
                if (app()->environment('local')) {
                    return [
                        'visitorsToday' => 123,
                        'visitorsMonth' => 456,
                        'visitorsTotal' => 789,
                    ];
                }

                try {
                    // Tarik data dari Google Analytics
                    $today = Analytics::fetchTotalVisitorsAndPageViews(Period::days(1))->sum('activeUsers');
                    
                    $month = Analytics::fetchTotalVisitorsAndPageViews(
                        Period::create(Carbon::now()->startOfMonth(), Carbon::now())
                    )->sum('activeUsers');
                    
                    // Asumsi web dicatat sejak tahun 2023. Ubah tahunnya jika perlu.
                    $total = Analytics::fetchTotalVisitorsAndPageViews(
                        Period::create(Carbon::create(2023, 1, 1), Carbon::now())
                    )->sum('activeUsers');

                    return [
                        'visitorsToday' => $today,
                        'visitorsMonth' => $month,
                        'visitorsTotal' => $total,
                    ];
                } catch (\Exception $e) {
                    // Jika error (karena API belum siap atau masalah koneksi), kembalikan angka 0
                    return [
                        'visitorsToday' => 0,
                        'visitorsMonth' => 0,
                        'visitorsTotal' => 0,
                    ];
                }
            });

            // Kirim variabel ke semua view
            $view->with($stats);
        });
    }
}