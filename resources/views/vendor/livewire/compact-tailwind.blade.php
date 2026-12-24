@if ($paginator->hasPages())
    @php
        $current  = $paginator->currentPage();
        $last     = $paginator->lastPage();
        $pageName = $paginator->getPageName();

        if ($last <= 5) {
            $pages = range(1, $last);
        } elseif ($current === 1) {
            $pages = [1, 2, '...', $last];
        } elseif ($current === 2) {
            $pages = [1, 2, 3, '...', $last];
        } elseif ($current === $last) {
            $pages = [1, '...', $last - 1, $last];
        } elseif ($current === $last - 1) {
            $pages = [1, '...', $last - 2, $last - 1, $last];
        } else {
            $pages = [1, '...', $current, '...', $last];
        }
    @endphp

    <nav role="navigation" aria-label="Navigasi Halaman" class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <!-- Info Jumlah Data -->
        <p class="text-xs text-slate-500 text-center sm:text-left tabular-nums">
            Menampilkan
            <span class="font-semibold text-slate-700">{{ $paginator->firstItem() }}</span>
            –
            <span class="font-semibold text-slate-700">{{ $paginator->lastItem() }}</span>
            dari
            <span class="font-semibold text-slate-700">{{ $paginator->total() }}</span>
            data
        </p>

        <!-- Tombol Navigasi Ringkas -->
        <div class="flex items-center justify-center sm:justify-end gap-1.5">
            {{-- Tombol Previous (<) --}}
            @if ($paginator->onFirstPage())
                <span aria-disabled="true" aria-label="Halaman sebelumnya"
                    class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-slate-200/80 bg-slate-50 text-slate-300 cursor-not-allowed">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                    </svg>
                </span>
            @else
                <button type="button"
                    wire:click="previousPage('{{ $pageName }}')"
                    wire:loading.attr="disabled"
                    aria-label="Halaman sebelumnya"
                    class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-blue-50 hover:text-blue-700 hover:border-blue-200 disabled:opacity-50 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                    </svg>
                </button>
            @endif

            {{-- Deretan Nomor Halaman Ringkas --}}
            @foreach ($pages as $page)
                @if ($page === '...')
                    <span wire:key="paginator-{{ $pageName }}-dots-{{ $loop->index }}"
                        aria-hidden="true"
                        class="inline-flex items-center justify-center w-7 h-8 text-xs font-medium text-slate-400 select-none">
                        &hellip;
                    </span>
                @elseif ($page === $current)
                    <span wire:key="paginator-{{ $pageName }}-page{{ $page }}"
                        aria-current="page"
                        class="inline-flex items-center justify-center min-w-[2rem] h-8 px-2 rounded-lg border border-blue-600 bg-blue-600 text-xs font-semibold text-white shadow-sm tabular-nums">
                        {{ $page }}
                    </span>
                @else
                    <button type="button"
                        wire:key="paginator-{{ $pageName }}-page{{ $page }}"
                        wire:click="gotoPage({{ $page }}, '{{ $pageName }}')"
                        wire:loading.attr="disabled"
                        aria-label="Ke halaman {{ $page }}"
                        class="inline-flex items-center justify-center min-w-[2rem] h-8 px-2 rounded-lg border border-slate-200 bg-white text-xs font-medium text-slate-600 hover:bg-blue-50 hover:text-blue-700 hover:border-blue-200 disabled:opacity-50 transition tabular-nums">
                        {{ $page }}
                    </button>
                @endif
            @endforeach

            {{-- Tombol Next (>) --}}
            @if ($paginator->hasMorePages())
                <button type="button"
                    wire:click="nextPage('{{ $pageName }}')"
                    wire:loading.attr="disabled"
                    aria-label="Halaman berikutnya"
                    class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-blue-50 hover:text-blue-700 hover:border-blue-200 disabled:opacity-50 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                    </svg>
                </button>
            @else
                <span aria-disabled="true" aria-label="Halaman berikutnya"
                    class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-slate-200/80 bg-slate-50 text-slate-300 cursor-not-allowed">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                    </svg>
                </span>
            @endif
        </div>
    </nav>
@endif