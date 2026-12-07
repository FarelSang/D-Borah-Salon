 @extends('layouts.app')

 @section('title', "History Reservasi - D'Borah Salon & Wedding")

 @section('content')
     <main class="min-h-screen bg-slate-50 py-10">
         <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

             <div class="mb-8">
                 <span class="text-sm font-semibold text-amber-600 tracking-wider uppercase">Riwayat Pemesanan</span>
                 <h1 class="text-3xl font-bold text-navy-900 mt-2">History Reservasi</h1>
                 <p class="text-slate-500 mt-2">Lihat seluruh reservasi yang pernah kamu lakukan di D'Borah Salon & Wedding.
                 </p>
             </div>

             @if ($reservasi->isEmpty())
                 <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center shadow-sm">
                     <div class="w-16 h-16 mx-auto rounded-full bg-slate-100 flex items-center justify-center mb-4">
                         <i data-lucide="calendar-x" class="w-8 h-8 text-slate-400"></i>
                     </div>
                     <h2 class="text-lg font-bold text-slate-800">Belum Ada Reservasi</h2>
                     <p class="text-sm text-slate-500 mt-2">Kamu belum memiliki riwayat reservasi.</p>
                     <a href="{{ route('layanan.index') }}"
                         class="inline-flex items-center gap-2 mt-6 px-6 py-3 rounded-xl bg-navy-900 text-white font-semibold hover:bg-navy-800 transition">
                         <i data-lucide="plus" class="w-4 h-4"></i>
                         Buat Reservasi
                     </a>
                 </div>
             @else
                 <div class="space-y-5">
                     @foreach ($reservasi as $r)
                         <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                             <div class="p-5 sm:p-6">
                                 <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-5">
                                     <div>
                                         <p class="text-xs text-slate-500 mb-1">Kode Reservasi</p>
                                         <h2 class="font-bold text-navy-900 text-lg">{{ $r->kode_reservasi }}</h2>
                                         <p class="text-xs text-slate-400 mt-1">
                                             Dipesan pada
                                             {{ \Carbon\Carbon::parse($r->tanggal_reservasi)->format('d M Y') }}
                                         </p>
                                     </div>

                                     <div class="flex flex-wrap gap-2">
                                         <span
                                             class="px-3 py-1.5 rounded-full text-xs font-semibold
                                            {{ $r->status == 'menunggu' ? 'bg-amber-100 text-amber-700' : '' }}
                                            {{ $r->status == 'dikonfirmasi' ? 'bg-blue-100 text-blue-700' : '' }}
                                            {{ $r->status == 'selesai' ? 'bg-green-100 text-green-700' : '' }}
                                            {{ $r->status == 'ditolak' ? 'bg-red-100 text-red-700' : '' }}
                                            {{ $r->status == 'dibatalkan' ? 'bg-slate-100 text-slate-600' : '' }}">
                                             {{ ucfirst($r->status) }}
                                         </span>

                                         @if ($r->pembayaran->isNotEmpty())
                                             @php
                                                 $pembayaran = $r->pembayaran->first();
                                             @endphp

                                             <span
                                                 class="px-3 py-1.5 rounded-full text-xs font-semibold
        {{ $pembayaran->status == 'menunggu' ? 'bg-amber-50 text-amber-600' : '' }}
        {{ $pembayaran->status == 'lunas' ? 'bg-green-100 text-green-700' : '' }}
        {{ $pembayaran->status == 'ditolak' ? 'bg-red-100 text-red-700' : '' }}">
                                                 Pembayaran: {{ ucfirst($pembayaran->status) }}
                                             </span>
                                         @endif
                                     </div>
                                 </div>

                                 <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 bg-slate-50 rounded-xl p-4 mb-5">
                                     <div>
                                         <p class="text-xs text-slate-500 mb-1">Tanggal Acara</p>
                                         <p class="text-sm font-semibold text-slate-800">
                                             {{ \Carbon\Carbon::parse($r->tanggal_acara)->format('d M Y') }}
                                         </p>
                                     </div>
                                     <div>
                                         <p class="text-xs text-slate-500 mb-1">Waktu Acara</p>
                                         <p class="text-sm font-semibold text-slate-800">
                                             {{ \Carbon\Carbon::parse($r->waktu_acara)->format('H:i') }} WIB
                                         </p>
                                     </div>
                                     <div>
                                         <p class="text-xs text-slate-500 mb-1">Lokasi Acara</p>
                                         <p class="text-sm font-semibold text-slate-800 line-clamp-2">
                                             {{ $r->lokasi_acara }}
                                         </p>
                                     </div>
                                 </div>

                                 <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                                     <div>
                                         <p class="text-xs text-slate-500 mb-1">Detail Pesanan</p>
                                         <div class="flex flex-wrap gap-2">
                                             @foreach ($r->detailReservasi as $detail)
                                                 @if ($detail->layanan)
                                                     <span class="text-xs bg-blue-50 text-blue-700 px-3 py-1.5 rounded-lg">
                                                         {{ $detail->layanan->nama_layanan }}
                                                     </span>
                                                 @elseif ($detail->detailBusana)
                                                     <span
                                                         class="text-xs bg-purple-50 text-purple-700 px-3 py-1.5 rounded-lg">
                                                         {{ $detail->detailBusana->busana->nama_busana ?? 'Busana' }}
                                                         ({{ $detail->detailBusana->ukuran }})
                                                     </span>
                                                 @endif
                                             @endforeach
                                         </div>
                                     </div>

                                     <a href="{{ route('reservasi.show', $r->id_reservasi) }}"
                                         class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-navy-900 text-white text-sm font-semibold hover:bg-navy-800 transition whitespace-nowrap">
                                         Lihat Detail
                                         <i data-lucide="arrow-right" class="w-4 h-4"></i>
                                     </a>
                                 </div>
                             </div>
                         </div>
                     @endforeach
                 </div>
             @endif

         </div>
     </main>
 @endsection
