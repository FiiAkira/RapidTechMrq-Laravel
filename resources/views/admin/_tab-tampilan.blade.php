{{-- Pilihan tampilan Daftar / Kalender untuk menu Invoice & Pelanggan --}}
@php
    $daftar = $mode === 'invoice' ? 'admin.invoices.index' : 'admin.customers.index';
    $kalender = $mode === 'invoice' ? 'admin.invoices.kalender' : 'admin.customers.kalender';
@endphp
<div class="inline-flex p-1 mb-6 rounded-xl border border-brand-border bg-brand-card text-sm">
    <a href="{{ route($daftar) }}"
        class="inline-flex items-center gap-2 px-4 py-2 rounded-lg transition {{ $aktif === 'daftar' ? 'bg-blue-600 text-white font-semibold' : 'text-brand-muted hover:text-brand-text' }}">
        <i class="fa-solid fa-list text-xs"></i> Daftar
    </a>
    <a href="{{ route($kalender) }}"
        class="inline-flex items-center gap-2 px-4 py-2 rounded-lg transition {{ $aktif === 'kalender' ? 'bg-blue-600 text-white font-semibold' : 'text-brand-muted hover:text-brand-text' }}">
        <i class="fa-solid fa-calendar-days text-xs"></i> Kalender
    </a>
</div>
