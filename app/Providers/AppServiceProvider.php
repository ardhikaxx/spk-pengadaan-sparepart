<?php

namespace App\Providers;

use App\Models\MooraCalculation;
use App\Models\Sparepart;
use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Illuminate\View\View as BladeView;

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

        Gate::define('manage-procurement', fn (User $user): bool => $user->isStafPengadaan());

        RateLimiter::for('login', function (Request $request): Limit {
            $key = Str::transliterate(Str::lower($request->string('username')->toString())).'|'.$request->ip();

            return Limit::perMinute(10)->by($key);
        });

        View::composer('components.topbar', function (BladeView $view): void {
            $latestCalculation = MooraCalculation::query()
                ->orderByDesc('calculated_at')
                ->orderByDesc('id')
                ->first();

            $urgentSpareparts = Sparepart::query()
                ->whereColumn('current_stock', '<=', 'rop')
                ->orderByRaw('(rop - current_stock) DESC')
                ->limit(4)
                ->get();

            $notifications = [];

            foreach ($urgentSpareparts as $sparepart) {
                $notifications[] = [
                    'type' => $sparepart->current_stock === 0 ? 'danger' : 'warning',
                    'title' => ($sparepart->current_stock === 0 ? 'Stok Habis: ' : 'Di Bawah ROP: ').$sparepart->description,
                    'desc' => sprintf(
                        'Stok %d unit (ROP %d unit, selisih %d)',
                        $sparepart->current_stock,
                        $sparepart->rop,
                        $sparepart->rop_gap,
                    ),
                    'meta' => 'Material '.$sparepart->material_number,
                ];
            }

            if ($latestCalculation !== null) {
                $notifications[] = [
                    'type' => 'info',
                    'title' => 'Perhitungan MOORA Tersimpan',
                    'desc' => sprintf(
                        'Peringkat #1: %s (Yi %.4f)',
                        $latestCalculation->top_sparepart_name ?? '-',
                        (float) $latestCalculation->top_yi_score,
                    ),
                    'meta' => $latestCalculation->calculated_at->timezone('Asia/Jakarta')->format('d M Y, H:i').' WIB',
                ];
            }

            $view->with([
                'topbarLatestCalculation' => $latestCalculation,
                'topbarNotifications' => $notifications,
            ]);
        });
    }
}
