@extends('layouts.admin')
@php
    $rp = fn ($n) => \App\Models\Invoice::rupiah((int) $n);
    $modeInvoice = $mode === 'invoice';
    $rute = $modeInvoice ? 'admin.invoices.kalender' : 'admin.customers.kalender';
    $sebelum = $bulan->copy()->subMonthNoOverflow()->format('Y-m');
    $sesudah = $bulan->copy()->addMonthNoOverflow()->format('Y-m');
    $namaHari = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
    $baru = fn ($inv) => substr((string) optional($servisPertama->get($inv->customer_id))->pertama, 0, 10) === $inv->tanggal->toDateString();
    $jumlahServis = fn ($inv) => (int) optional($servisPertama->get($inv->customer_id))->jumlah;
@endphp
@section('title', 'Kalender '.($modeInvoice ? 'Invoice' : 'Pelanggan'))

@section('content')
    @include('admin._tab-tampilan', ['aktif' => 'kalender', 'mode' => $mode])

    {{-- Kepala: bulan & navigasi --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-5">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">{{ $bulan->locale('id')->translatedFormat('F Y') }}</h1>
            <p class="text-sm text-brand-muted mt-1">{{ $modeInvoice ? 'Klik tanggal untuk melihat nota servis di hari itu.' : 'Klik tanggal untuk melihat siapa saja yang servis di hari itu.' }}</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route($rute, ['bulan' => $sebelum]) }}" title="Bulan sebelumnya" class="w-10 h-10 inline-flex items-center justify-center rounded-xl border border-brand-border text-brand-muted hover:text-white hover:border-blue-500 transition"><i class="fa-solid fa-chevron-left text-xs"></i></a>
            <a href="{{ route($rute) }}" class="px-4 h-10 inline-flex items-center whitespace-nowrap rounded-xl border border-brand-border text-sm font-semibold text-brand-muted hover:text-white hover:border-blue-500 transition">Hari ini</a>
            <a href="{{ route($rute, ['bulan' => $sesudah]) }}" title="Bulan berikutnya" class="w-10 h-10 inline-flex items-center justify-center rounded-xl border border-brand-border text-brand-muted hover:text-white hover:border-blue-500 transition"><i class="fa-solid fa-chevron-right text-xs"></i></a>
            <form method="GET" action="{{ route($rute) }}">
                <input type="month" name="bulan" value="{{ $bulan->format('Y-m') }}" onchange="this.form.submit()" aria-label="Pilih bulan"
                    data-rt-month data-counts='@json($perBulan)'
                    class="h-10 px-3 rounded-xl bg-brand-card border border-brand-border text-sm text-brand-text focus:outline-none focus:border-blue-500 [color-scheme:dark]" />
            </form>
        </div>
    </div>

    {{-- Ringkasan bulan --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 mb-5">
        @php
            $kartu = [
                ['Servis bulan ini', $ringkasan['servis'], 'fa-screwdriver-wrench', 'text-blue-400'],
                ['Hari ada servis', $ringkasan['hari_aktif'].' hari', 'fa-calendar-check', 'text-blue-400'],
                $modeInvoice
                    ? ['Pemasukan lunas', $rp($ringkasan['pemasukan']), 'fa-wallet', 'text-green-400']
                    : ['Pelanggan', $ringkasan['pelanggan'].' orang', 'fa-users', 'text-green-400'],
                $modeInvoice
                    ? ['Hari tersibuk', $ringkasan['tersibuk'] ? \Illuminate\Support\Carbon::parse($ringkasan['tersibuk'])->locale('id')->translatedFormat('d M') : '-', 'fa-fire', 'text-orange-400']
                    : ['Pelanggan baru', $ringkasan['baru'].' orang', 'fa-star', 'text-yellow-400'],
            ];
        @endphp
        @foreach ($kartu as [$k, $v, $ikon, $w])
            <div class="rounded-2xl border border-brand-border bg-brand-card p-4">
                <p class="text-[11px] text-brand-muted flex items-center gap-1.5"><i class="fa-solid {{ $ikon }} {{ $w }}"></i> {{ $k }}</p>
                <p class="text-lg sm:text-xl font-extrabold font-mono mt-1">{{ $v }}</p>
            </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 items-start">

        {{-- Kalender --}}
        <div class="lg:col-span-2 rounded-2xl border border-brand-border bg-brand-card p-2 sm:p-4">
            <div class="grid grid-cols-7 gap-1 sm:gap-2 mb-1 sm:mb-2">
                @foreach ($namaHari as $i => $h)
                    <div class="text-center text-[10px] sm:text-[11px] font-mono font-semibold uppercase tracking-wider py-1 {{ $i === 6 ? 'text-red-400/80' : 'text-brand-muted' }}">{{ $h }}</div>
                @endforeach
            </div>

            <div class="grid grid-cols-7 gap-1 sm:gap-2">
                @for ($hari = $awalGrid->copy(); $hari->lte($akhirGrid); $hari->addDay())
                    @php
                        $kunci = $hari->toDateString();
                        $daftar = $perTanggal->get($kunci) ?? collect();
                        $n = $daftar->count();
                        $diBulan = $hari->isSameMonth($bulan);
                        $terpilih = $dipilih && $hari->isSameDay($dipilih);
                        $tingkat = $n === 0 ? '' : ($n / $maks > 0.66 ? 'bg-blue-600/30' : ($n / $maks > 0.33 ? 'bg-blue-600/20' : 'bg-blue-600/10'));
                        $adaBelum = $daftar->contains(fn ($i) => ! $i->lunas());
                        $adaBaru = $daftar->contains($baru);
                    @endphp
                    <a href="{{ route($rute, ['bulan' => $bulan->format('Y-m'), 'tanggal' => $kunci]) }}#detail"
                        aria-label="{{ $hari->locale('id')->translatedFormat('d F Y') }}: {{ $n }} servis"
                        class="relative flex flex-col min-h-[58px] sm:min-h-[96px] p-1.5 sm:p-2 rounded-lg sm:rounded-xl border transition
                               {{ $terpilih ? 'border-blue-500 ring-2 ring-blue-500/40' : 'border-brand-border hover:border-blue-500/60' }}
                               {{ $tingkat ?: 'bg-brand-dark' }} {{ $diBulan ? '' : 'opacity-35' }}">
                        <div class="flex items-center justify-between gap-1">
                            <span class="text-xs sm:text-sm font-bold font-mono leading-none
                                         {{ $hari->isToday() ? 'w-6 h-6 -m-0.5 rounded-full bg-blue-600 text-white flex items-center justify-center' : ($hari->isSunday() ? 'text-red-400/80' : 'text-brand-text') }}">{{ $hari->day }}</span>
                            @if ($n)
                                <span class="hidden sm:inline-flex items-center gap-1 px-1.5 py-0.5 rounded-md bg-blue-600 text-white text-[10px] font-bold leading-none whitespace-nowrap shrink-0">{{ $n }} servis</span>
                            @endif
                        </div>

                        @if ($n)
                            {{-- HP: angka besar + titik status --}}
                            <div class="sm:hidden flex-1 flex flex-col items-center justify-center">
                                <span class="text-base font-extrabold font-mono text-blue-300 leading-none">{{ $n }}</span>
                                <span class="flex gap-0.5 mt-1">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $adaBelum ? 'bg-orange-400' : 'bg-green-400' }}"></span>
                                    @if (! $modeInvoice && $adaBaru)<span class="w-1.5 h-1.5 rounded-full bg-yellow-400"></span>@endif
                                </span>
                            </div>
                            {{-- Desktop: nama pelanggan --}}
                            <div class="hidden sm:flex flex-col gap-0.5 mt-1.5 min-w-0">
                                @foreach ($daftar->take(2) as $inv)
                                    <span class="flex items-center gap-1 text-[10px] leading-tight text-brand-text min-w-0">
                                        <span class="w-1.5 h-1.5 shrink-0 rounded-full {{ $inv->lunas() ? 'bg-green-400' : 'bg-orange-400' }}"></span>
                                        <span class="truncate">{{ $inv->customer->nama }}</span>
                                        @if (! $modeInvoice && $baru($inv))<i class="fa-solid fa-star text-yellow-400 text-[8px] shrink-0" title="Pelanggan baru"></i>@endif
                                    </span>
                                @endforeach
                                @if ($n > 2)
                                    <span class="text-[10px] text-brand-muted">+{{ $n - 2 }} lainnya</span>
                                @endif
                            </div>
                        @endif
                    </a>
                @endfor
            </div>

            {{-- Keterangan --}}
            <div class="flex flex-wrap items-center gap-x-4 gap-y-1 mt-3 px-1 text-[11px] text-brand-muted">
                <span class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-green-400"></span> Lunas</span>
                <span class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-orange-400"></span> Ada yang belum lunas</span>
                @unless ($modeInvoice)
                    <span class="flex items-center gap-1.5"><i class="fa-solid fa-star text-yellow-400 text-[9px]"></i> Pelanggan baru</span>
                @endunless
                <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-blue-600/30 border border-brand-border"></span> Makin pekat = makin ramai</span>
            </div>
        </div>

        {{-- Detail tanggal terpilih --}}
        <aside id="detail" class="rounded-2xl border border-brand-border bg-brand-card p-5 lg:sticky lg:top-24 scroll-mt-28">
            @if (! $dipilih)
                <div class="text-center py-8 text-brand-muted">
                    <i class="fa-regular fa-hand-pointer text-2xl mb-3"></i>
                    <p class="text-sm">Pilih tanggal di kalender untuk melihat servis di hari itu.</p>
                </div>
            @else
                <p class="text-[11px] font-mono uppercase tracking-widest text-brand-muted">{{ $dipilih->locale('id')->translatedFormat('l') }}</p>
                <h2 class="text-lg font-extrabold">{{ $dipilih->locale('id')->translatedFormat('d F Y') }}</h2>
                <p class="text-xs text-brand-muted mt-0.5 mb-4">
                    {{ $hariIni->count() }} servis @if ($hariIni->count()) · {{ $rp($hariIni->sum('total')) }} @endif
                </p>

                @forelse ($hariIni as $inv)
                    @if ($modeInvoice)
                        <a href="{{ route('admin.invoices.show', $inv) }}" class="block rounded-xl border border-brand-border bg-brand-dark p-3.5 mb-2 hover:border-blue-500/60 transition">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="font-mono text-[11px] text-brand-muted">{{ $inv->nomor }}</p>
                                    <p class="text-sm font-bold truncate">{{ $inv->customer->nama }}</p>
                                    <p class="text-[11px] text-brand-muted truncate">{{ $inv->perangkat }} · {{ $inv->layanan }}</p>
                                </div>
                                <div class="text-right shrink-0">
                                    <p class="font-mono text-sm font-bold">{{ $rp($inv->total) }}</p>
                                    <p class="text-[10px] font-bold {{ $inv->lunas() ? 'text-green-400' : 'text-orange-400' }}">{{ $inv->lunas() ? 'Lunas' : 'Belum lunas' }}</p>
                                </div>
                            </div>
                        </a>
                    @else
                        <a href="{{ route('admin.customers.show', $inv->customer) }}" class="block rounded-xl border border-brand-border bg-brand-dark p-3.5 mb-2 hover:border-blue-500/60 transition">
                            <div class="flex items-center gap-3">
                                <span class="w-9 h-9 shrink-0 rounded-full bg-blue-600/15 text-blue-400 font-extrabold font-mono flex items-center justify-center">{{ strtoupper(mb_substr($inv->customer->nama, 0, 1)) }}</span>
                                <div class="min-w-0 flex-1">
                                    <p class="text-sm font-bold truncate">{{ $inv->customer->nama }}</p>
                                    <p class="text-[11px] text-brand-muted truncate">{{ $inv->perangkat }} · {{ $inv->layanan }}</p>
                                </div>
                                @if ($baru($inv))
                                    <span class="shrink-0 px-2 py-0.5 rounded-full bg-yellow-400/15 text-yellow-300 text-[10px] font-bold"><i class="fa-solid fa-star mr-0.5"></i> Baru</span>
                                @else
                                    <span class="shrink-0 px-2 py-0.5 rounded-full bg-blue-600/15 text-blue-300 text-[10px] font-bold">Langganan · {{ $jumlahServis($inv) }}x</span>
                                @endif
                            </div>
                        </a>
                    @endif
                @empty
                    <p class="text-sm text-brand-muted mb-4">Tidak ada servis di tanggal ini.</p>
                @endforelse

                @if ($dipilih->lte(today()))
                    <a href="{{ route('admin.invoices.create', ['tanggal' => $dipilih->toDateString()]) }}"
                        class="mt-3 flex items-center justify-center gap-2 py-2.5 rounded-xl border border-dashed border-brand-border text-xs font-semibold text-brand-muted hover:text-blue-400 hover:border-blue-500 transition">
                        <i class="fa-solid fa-plus"></i> Buat invoice di tanggal ini
                    </a>
                @endif
            @endif
        </aside>
    </div>
@endsection
