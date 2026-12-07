@if ($paginator->hasPages())
    <nav class="flex items-center justify-center gap-3 text-sm" aria-label="{{ __('Halaman') }}">
        @if ($paginator->onFirstPage())
            <span class="px-4 py-2 rounded-xl border border-brand-border text-brand-muted opacity-40">{{ __('Sebelumnya') }}</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="px-4 py-2 rounded-xl border border-brand-border text-brand-text hover:border-blue-500 transition">{{ __('Sebelumnya') }}</a>
        @endif
        <span class="text-brand-muted font-mono text-xs">{{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}</span>
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="px-4 py-2 rounded-xl border border-brand-border text-brand-text hover:border-blue-500 transition">{{ __('Berikutnya') }}</a>
        @else
            <span class="px-4 py-2 rounded-xl border border-brand-border text-brand-muted opacity-40">{{ __('Berikutnya') }}</span>
        @endif
    </nav>
@endif
