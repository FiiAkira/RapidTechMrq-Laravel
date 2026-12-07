@extends('layouts.admin')
@section('title', 'Data Pelanggan')
@php($rp = fn ($n) => \App\Models\Invoice::rupiah((int) $n))

@section('content')
    @include('admin._tab-tampilan', ['aktif' => 'daftar', 'mode' => 'pelanggan'])

    <div class="mb-6">
        <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Data Pelanggan</h1>
        <p class="text-sm text-brand-muted mt-1">{{ $customers->total() }} pelanggan tersimpan otomatis dari invoice servis.</p>
    </div>

    <form method="GET" class="relative mb-5">
        <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-brand-muted text-xs"></i>
        <input name="q" value="{{ $cari }}" type="search" placeholder="Cari nama atau nomor WA..."
            class="w-full pl-9 pr-3.5 py-2.5 rounded-xl bg-brand-card border border-brand-border text-sm focus:outline-none focus:border-blue-500" />
    </form>

    @if ($customers->isEmpty())
        <div class="rounded-2xl border border-dashed border-brand-border p-12 text-center text-brand-muted">
            <i class="fa-solid fa-users text-2xl mb-3"></i>
            <p>{{ $cari ? 'Tidak ada pelanggan yang cocok.' : 'Pelanggan akan muncul di sini setelah invoice pertama dibuat.' }}</p>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach ($customers as $c)
                <div class="group relative">
                <a href="{{ route('admin.customers.show', $c) }}" class="block h-full rounded-2xl border border-brand-border bg-brand-card p-5 hover:border-blue-500/50 transition">
                    <div class="flex items-center gap-3 pr-9">
                        <span class="w-11 h-11 rounded-full bg-blue-600/15 text-blue-400 font-extrabold font-mono flex items-center justify-center">{{ strtoupper(mb_substr($c->nama, 0, 1)) }}</span>
                        <span class="min-w-0">
                            <span class="block font-bold truncate">{{ $c->nama }}</span>
                            <span class="block text-xs font-mono text-brand-muted">{{ $c->waTampil() ?? 'Tanpa nomor WA' }}</span>
                        </span>
                    </div>
                    <div class="grid grid-cols-3 gap-2 mt-4 text-center">
                        <div class="rounded-lg bg-brand-dark py-2">
                            <p class="text-base font-extrabold font-mono">{{ $c->invoices_count }}</p>
                            <p class="text-[10px] text-brand-muted">servis</p>
                        </div>
                        <div class="col-span-2 rounded-lg bg-brand-dark py-2">
                            <p class="text-sm font-extrabold font-mono mt-0.5">{{ $rp($c->total_belanja) }}</p>
                            <p class="text-[10px] text-brand-muted">total transaksi</p>
                        </div>
                    </div>
                    @if ($c->servis_terakhir)
                        <p class="text-[11px] text-brand-muted mt-3">Servis terakhir {{ \Illuminate\Support\Carbon::parse($c->servis_terakhir)->locale('id')->translatedFormat('d M Y') }}</p>
                    @endif
                </a>
                {{-- Di luar <a> supaya klik hapus tidak ikut membuka halaman pelanggan --}}
                <div class="absolute top-4 right-4">
                    @include('admin.customers._hapus', [
                        'customer' => $c,
                        'jumlah' => $c->invoices_count,
                        'total' => $c->total_belanja,
                        'kelas' => 'w-9 h-9 inline-flex items-center justify-center rounded-lg text-brand-muted hover:text-red-400 hover:bg-red-500/10 transition sm:opacity-0 sm:group-hover:opacity-100 focus-visible:opacity-100',
                        'isi' => '<i class="fa-solid fa-trash-can text-sm"></i>',
                    ])
                </div>
                </div>
            @endforeach
        </div>
        <div class="mt-6">{{ $customers->links('partials.pagination') }}</div>
    @endif
@endsection
