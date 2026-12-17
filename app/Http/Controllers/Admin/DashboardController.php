<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Pembayaran;
use App\Models\Pendaftaran;

class DashboardController extends Controller
{
    public function index()
    {
        $totalRevenue = Pembayaran::where('status_bayar', 'terverifikasi')->sum('jumlah_bayar');
        $pendingPaymentsCount = Pembayaran::where('status_bayar', 'menunggu')->count();
        $totalEvents = Event::count();
        $publishedEventsCount = Event::where('status', 'published')->count();
        $totalRegistrations = Pendaftaran::count();
        $checkedInCount = Pendaftaran::where('status_pendaftaran', 'checked_in')->count();

        $recentPayments = Pembayaran::with('pendaftaran.event')
            ->latest('id')
            ->limit(8)
            ->get();

        $activeEvents = Event::with(['kategori', 'tiket'])
            ->where('status', 'published')
            ->orderBy('tanggal_mulai')
            ->get();

        return view('admin.dashboard', compact(
            'totalRevenue',
            'pendingPaymentsCount',
            'totalEvents',
            'publishedEventsCount',
            'totalRegistrations',
            'checkedInCount',
            'recentPayments',
            'activeEvents'
        ));
    }
}
