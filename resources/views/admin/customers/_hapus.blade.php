{{-- Form hapus pelanggan + modal konfirmasi.
     Parameter: $customer, $jumlah (jumlah invoice), $total (nilai transaksi), $kelas (kelas tombol), $isi (isi tombol). --}}
@php
    $adaInvoice = $jumlah > 0;
    $pesan = $adaInvoice
        ? "Semua {$jumlah} invoice milik pelanggan ini, beserta bukti pembayarannya, ikut terhapus permanen. Omzet di ringkasan invoice juga akan berkurang."
        : 'Pelanggan ini belum punya invoice, jadi tidak ada data servis yang ikut terhapus.';
@endphp
<form method="POST" action="{{ route('admin.customers.destroy', $customer) }}"
    data-konfirmasi
    data-judul="Hapus {{ $customer->nama }}?"
    data-pesan="{{ $pesan }}"
    data-tombol="{{ $adaInvoice ? 'Hapus pelanggan & '.$jumlah.' invoice' : 'Ya, hapus pelanggan' }}"
    @if ($adaInvoice) data-ketik="HAPUS" @endif
    onsubmit="return confirm(this.dataset.pesan)">
    @csrf @method('DELETE')
    <template data-detail>
        <div class="rounded-xl border border-brand-border bg-brand-dark/60 divide-y divide-brand-border text-sm">
            <div class="flex items-center gap-3 px-4 py-3">
                <span class="w-9 h-9 shrink-0 rounded-full bg-blue-600/15 text-blue-400 font-extrabold font-mono flex items-center justify-center">{{ strtoupper(mb_substr($customer->nama, 0, 1)) }}</span>
                <span class="min-w-0">
                    <span class="block font-semibold text-brand-text truncate">{{ $customer->nama }}</span>
                    <span class="block text-xs font-mono text-brand-muted">{{ $customer->waTampil() ?? 'Tanpa nomor WA' }}</span>
                </span>
            </div>
            <div class="flex items-center justify-between gap-3 px-4 py-2.5">
                <span class="text-brand-muted">Invoice ikut terhapus</span>
                <span class="font-bold {{ $adaInvoice ? 'text-red-400' : 'text-brand-text' }}">{{ $jumlah }}</span>
            </div>
            @if ($adaInvoice)
                <div class="flex items-center justify-between gap-3 px-4 py-2.5">
                    <span class="text-brand-muted">Nilai transaksi</span>
                    <span class="font-bold text-brand-text">{{ \App\Models\Invoice::rupiah((int) $total) }}</span>
                </div>
            @endif
        </div>
    </template>
    <button type="submit" class="{{ $kelas }}" title="Hapus pelanggan" aria-label="Hapus pelanggan {{ $customer->nama }}">{!! $isi !!}</button>
</form>
