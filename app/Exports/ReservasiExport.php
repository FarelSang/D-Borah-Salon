<?php

namespace App\Exports;

use App\Models\Reservasi;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ReservasiExport implements FromCollection, WithHeadings
{
    public function collection(): Collection
    {
        return Reservasi::with([
            'user',
            'detailReservasi.layanan',
            'detailReservasi.detailBusana'
        ])->get()->map(function ($reservasi) {
            return [
                $reservasi->kode_reservasi,
                $reservasi->user->name ?? '-',
                $reservasi->detailReservasi->map(function ($detail) {
                    return $detail->layanan->nama_layanan
                        ?? $detail->detailBusana->nama_busana
                        ?? '-';
                })->implode(', '),
                $reservasi->tanggal_reservasi,
                $reservasi->tanggal_acara,
                $reservasi->waktu_acara,
                $reservasi->lokasi_acara,
                $reservasi->status,
                $reservasi->catatan ?? '-',
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Kode Reservasi',
            'Nama Pelanggan',
            'Layanan / Busana',
            'Tanggal Pemesanan',
            'Tanggal Acara',
            'Waktu Acara',
            'Lokasi Acara',
            'Status',
            'Catatan',
        ];
    }
}