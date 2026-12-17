<?php

namespace App\Support;

use Carbon\Carbon;

class Format
{
    public static function rupiah(int $amount): string
    {
        if ($amount === 0) {
            return 'Gratis';
        }

        return 'Rp ' . number_format($amount, 0, ',', '.');
    }

    public static function tanggalId(mixed $date): string
    {
        if (! $date) {
            return '-';
        }

        try {
            return Carbon::parse($date)->locale('id')->translatedFormat('d M Y');
        } catch (\Throwable) {
            return (string) $date;
        }
    }

    public static function eventStatus(string $status): array
    {
        return match ($status) {
            'published' => [
                'label' => 'Dipublikasikan',
                'class' => 'bg-emerald-50 text-emerald-800 border border-emerald-200',
            ],
            'draft' => [
                'label' => 'Draf',
                'class' => 'bg-amber-50 text-amber-800 border border-amber-200',
            ],
            default => [
                'label' => 'Selesai',
                'class' => 'bg-slate-100 text-slate-700 border border-slate-200',
            ],
        };
    }

    public static function registrationStatus(string $status): array
    {
        return match ($status) {
            'confirmed' => [
                'label' => 'Terkonfirmasi',
                'class' => 'bg-emerald-50 text-emerald-800 border border-emerald-200',
            ],
            'checked_in' => [
                'label' => 'Sudah Check-in',
                'class' => 'bg-blue-50 text-blue-800 border border-blue-200',
            ],
            'pending' => [
                'label' => 'Menunggu Verifikasi',
                'class' => 'bg-amber-50 text-amber-800 border border-amber-200',
            ],
            default => [
                'label' => 'Dibatalkan',
                'class' => 'bg-rose-50 text-rose-800 border border-rose-200',
            ],
        };
    }

    public static function paymentStatus(string $status): array
    {
        return match ($status) {
            'terverifikasi' => [
                'label' => 'Terverifikasi',
                'class' => 'bg-emerald-50 text-emerald-800 border border-emerald-200',
            ],
            'menunggu' => [
                'label' => 'Menunggu',
                'class' => 'bg-amber-50 text-amber-800 border border-amber-200',
            ],
            default => [
                'label' => 'Ditolak',
                'class' => 'bg-rose-50 text-rose-800 border border-rose-200',
            ],
        };
    }

    public static function qrCells(string $code): array
    {
        $cells = [];
        $hash = 0;
        $len = strlen($code);
        for ($i = 0; $i < $len; $i++) {
            $hash = ($hash * 31 + ord($code[$i])) % 9973;
        }
        for ($r = 0; $r < 7; $r++) {
            for ($c = 0; $c < 7; $c++) {
                $isCorner = ($r < 2 && $c < 2) || ($r < 2 && $c > 4) || ($r > 4 && $c < 2);
                $bit = (($hash + $r * 13 + $c * 7) % 3) !== 0;
                $cells[] = $isCorner || $bit;
            }
        }

        return $cells;
    }
}
