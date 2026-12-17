<?php

namespace App\Providers;

use App\Models\Event;
use App\Models\KategoriEvent;
use App\Models\Pembayaran;
use App\Models\Pendaftaran;
use App\Models\Tiket;
use App\Models\User;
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
        View::composer('layouts.admin', function ($view) {
            $view->with('adminCounts', [
                'kategori' => KategoriEvent::count(),
                'events' => Event::count(),
                'tiket' => Tiket::count(),
                'pendaftaran' => Pendaftaran::count(),
                'pembayaran' => Pembayaran::count(),
                'pending_pembayaran' => Pembayaran::where('status_bayar', 'menunggu')->count(),
                'users' => User::count(),
            ]);
        });
    }
}
