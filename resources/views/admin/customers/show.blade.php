@extends('layouts.admin')
@section('title', $customer->nama)
@php($rp = fn ($n) => \App\Models\Invoice::rupiah((int) $n))

@section('content')
    <a href="{{ route('admin.customers.index') }}" class="inline-flex items-center gap-2 text-sm text-brand-muted hover:text-brand-text mb-6">
        <i class="fa-solid fa-arrow-left text-xs"></i> Semua pelanggan
    </a>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
        <aside class="flex flex-col gap-5">
            <div class="rounded-2xl border border-brand-border bg-brand-card p-5">
                <div class="flex items-center gap-3 mb-5">
                    <span class="w-14 h-14 rounded-full bg-blue-600/15 text-blue-400 text-xl font-extrabold font-mono flex items-center justify-center">{{ strtoupper(mb_substr($customer->nama, 0, 1)) }}</span>
                    <div class="min-w-0">
                        <h1 class="text-xl font-extrabold truncate">{{ $customer->nama }}</h1>
                        <p class="text-xs text-brand-muted">Pelanggan sejak {{ $customer->created_at->locale('id')->translatedFormat('F Y') }}</p>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-2 mb-5 text-center">
                    <div class="rounded-xl bg-brand-dark py-3">
                        <p class="text-xl font-extrabold font-mono">{{ $invoices->count() }}</p>
                        <p class="text-[10px] text-brand-muted">kali servis</p>
                    </div>
                    <div class="rounded-xl bg-brand-dark py-3">
                        <p class="text-sm font-extrabold font-mono mt-1">{{ $rp($invoices->sum('total')) }}</p>
                        <p class="text-[10px] text-brand-muted">total transaksi</p>
                    </div>
                </div>
                @if ($customer->wa)
                    <a href="https://wa.me/{{ $customer->wa }}" target="_blank" rel="noopener noreferrer"
                        class="flex items-center justify-center gap-2 py-2.5 rounded-xl bg-green-600 hover:bg-green-500 text-white text-sm font-bold transition mb-2">
                        <i class="fa-brands fa-whatsapp"></i> Chat {{ $customer->waTampil() }}
                    </a>
                @endif
                <a href="{{ route('admin.invoices.create', ['pelanggan' => $customer->id]) }}"
                    class="flex items-center justify-center gap-2 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-sm font-bold transition">
                    <i class="fa-solid fa-plus"></i> Servis baru
                </a>
            </div>

            <form method="POST" action="{{ route('admin.customers.update', $customer) }}" class="rounded-2xl border border-brand-border bg-brand-card p-5 flex flex-col gap-3">
                @csrf @method('PUT')
                <p class="text-[11px] font-mono uppercase tracking-widest text-brand-muted">Ubah data</p>
                @if ($errors->any())
                    <p class="text-xs text-red-400">{{ $errors->first() }}</p>
                @endif
                <input name="nama" value="{{ old('nama', $customer->nama) }}" required maxlength="100" placeholder="Nama"
                    class="w-full px-3.5 py-2.5 rounded-xl bg-brand-dark border border-brand-border text-sm focus:outline-none focus:border-blue-500" />
                <input name="wa" value="{{ old('wa', $customer->waTampil()) }}" maxlength="20" inputmode="tel" placeholder="Nomor WhatsApp"
                    class="w-full px-3.5 py-2.5 rounded-xl bg-brand-dark border border-brand-border text-sm font-mono focus:outline-none focus:border-blue-500" />
                <textarea name="catatan" rows="3" maxlength="1000" placeholder="Catatan internal (opsional), misalnya: pelanggan langganan kantor X"
                    class="w-full px-3.5 py-2.5 rounded-xl bg-brand-dark border border-brand-border text-sm focus:outline-none focus:border-blue-500">{{ old('catatan', $customer->catatan) }}</textarea>
                <button class="py-2 rounded-lg border border-brand-border text-xs font-semibold text-brand-muted hover:text-blue-400 hover:border-blue-500 transition">Simpan</button>
            </form>

            <div class="rounded-2xl border border-red-500/25 bg-red-500/[0.04] p-5">
                <p class="text-[11px] font-mono uppercase tracking-widest text-red-400/90">Hapus pelanggan</p>
                <p class="text-xs text-brand-muted mt-2 leading-relaxed">
                    @if ($invoices->count())
                        {{ $invoices->count() }} invoice milik pelanggan ini ikut terhapus. Cocok untuk membersihkan data uji coba.
                    @else
                        Pelanggan ini belum punya invoice.
                    @endif
                </p>
                <div class="mt-3">
                    @include('admin.customers._hapus', [
                        'customer' => $customer,
                        'jumlah' => $invoices->count(),
                        'total' => $invoices->sum('total'),
                        'kelas' => 'w-full inline-flex items-center justify-center gap-2 py-2 rounded-lg border border-red-500/40 text-xs font-semibold text-red-400 hover:bg-red-500/10 hover:border-red-500 transition',
                        'isi' => '<i class="fa-solid fa-trash-can"></i> Hapus pelanggan',
                    ])
                </div>
            </div>
        </aside>

        <section class="lg:col-span-2">
            <h2 class="text-lg font-extrabold mb-4">Riwayat servis</h2>
            @forelse ($invoices as $inv)
                <a href="{{ route('admin.invoices.show', $inv) }}" class="block rounded-2xl border border-brand-border bg-brand-card p-5 mb-3 hover:border-blue-500/50 transition">
                    <div class="flex items-start justify-between gap-4">
                        <div class="min-w-0">
                            <p class="font-mono text-xs text-brand-muted">{{ $inv->nomor }} · {{ $inv->tanggal->locale('id')->translatedFormat('d F Y') }}</p>
                            <p class="font-bold mt-1 truncate">{{ $inv->perangkat }}</p>
                            <p class="text-xs text-brand-muted mt-0.5">{{ $inv->layanan }}@if ($inv->teknisi) · {{ $inv->teknisi }}@endif</p>
                        </div>
                        <div class="text-right shrink-0">
                            <p class="font-mono font-extrabold">{{ $rp($inv->total) }}</p>
                            <p class="text-[11px] font-bold mt-1 {{ $inv->lunas() ? 'text-green-400' : 'text-orange-400' }}">{{ $inv->lunas() ? 'Lunas' : 'Belum lunas' }}</p>
                        </div>
                    </div>
                    <p class="text-xs text-brand-muted mt-3 line-clamp-2"><span class="text-brand-text font-semibold">Kendala:</span> {{ $inv->keluhan }}</p>
                    @if ($inv->garansi_sampai)
                        <p class="text-[11px] mt-2 {{ $inv->garansi_sampai->isFuture() || $inv->garansi_sampai->isToday() ? 'text-green-400' : 'text-brand-muted' }}">
                            <i class="fa-solid fa-shield-halved mr-1"></i>
                            {{ $inv->garansi_sampai->isFuture() || $inv->garansi_sampai->isToday() ? 'Garansi aktif sampai ' : 'Garansi berakhir ' }}{{ $inv->garansi_sampai->locale('id')->translatedFormat('d M Y') }}
                        </p>
                    @endif
                </a>
            @empty
                <div class="rounded-2xl border border-dashed border-brand-border p-10 text-center text-brand-muted">Belum ada riwayat servis.</div>
            @endforelse
        </section>
    </div>
@endsection
