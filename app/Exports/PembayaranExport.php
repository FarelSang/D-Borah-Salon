<?php

namespace App\Exports;

use App\Models\Pembayaran;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PembayaranExport implements FromCollection, WithHeadings
{
    public function collection(): Collection
    {
        return Pembayaran::with('reservasi.user')
            ->latest()
            ->get()
            ->map(function ($pembayaran) {
                return [
                    $pembayaran->reservasi->kode_reservasi ?? '-',
                    $pembayaran->reservasi->user->name ?? '-',
                    $pembayaran->tanggal_pembayaran,
                    $pembayaran->metode_pembayaran,
                    $pembayaran->jumlah_bayar,
                    $pembayaran->status,
                ];
            });
    }

    public function headings(): array
    {
        return [
            'Kode Reservasi',
            'Nama Pelanggan',
            'Tanggal Pembayaran',
            'Metode Pembayaran',
            'Jumlah Bayar',
            'Status Pembayaran',
        ];
    }
}