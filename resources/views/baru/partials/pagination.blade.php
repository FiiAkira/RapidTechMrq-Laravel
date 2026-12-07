@if ($paginator->hasPages())
    <nav class="paginasi" aria-label="{{ __('Halaman') }}">
        @if ($paginator->onFirstPage())
            <span class="tombol tombol--garis tombol--kecil is-mati" aria-disabled="true">{{ __('Sebelumnya') }}</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="tombol tombol--garis tombol--kecil">{{ __('Sebelumnya') }}</a>
        @endif
        <span class="paginasi__nomor">{{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}</span>
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="tombol tombol--garis tombol--kecil">{{ __('Berikutnya') }}</a>
        @else
            <span class="tombol tombol--garis tombol--kecil is-mati" aria-disabled="true">{{ __('Berikutnya') }}</span>
        @endif
    </nav>
@endif
