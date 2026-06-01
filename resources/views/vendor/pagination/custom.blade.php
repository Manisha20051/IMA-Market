@if ($paginator->hasPages())
<nav class="flex items-center gap-2 justify-center flex-wrap">
    {{-- Previous --}}
    @if ($paginator->onFirstPage())
    <span class="px-3 py-2 rounded-lg text-sm text-gray-600 cursor-not-allowed" style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.06);">‹</span>
    @else
    <a href="{{ $paginator->previousPageUrl() }}" class="px-3 py-2 rounded-lg text-sm text-gray-400 hover:text-white transition-all" style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.06);">‹</a>
    @endif

    {{-- Pages --}}
    @foreach ($elements as $element)
        @if (is_string($element))
        <span class="px-3 py-2 text-gray-500 text-sm">{{ $element }}</span>
        @endif

        @if (is_array($element))
            @foreach ($element as $page => $url)
            @if ($page == $paginator->currentPage())
            <span class="px-4 py-2 rounded-lg text-sm font-semibold text-black" style="background: linear-gradient(135deg, #00d4ff, #0066ff);">{{ $page }}</span>
            @else
            <a href="{{ $url }}" class="px-3 py-2 rounded-lg text-sm text-gray-400 hover:text-white transition-all" style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.06);">{{ $page }}</a>
            @endif
            @endforeach
        @endif
    @endforeach

    {{-- Next --}}
    @if ($paginator->hasMorePages())
    <a href="{{ $paginator->nextPageUrl() }}" class="px-3 py-2 rounded-lg text-sm text-gray-400 hover:text-white transition-all" style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.06);">›</a>
    @else
    <span class="px-3 py-2 rounded-lg text-sm text-gray-600 cursor-not-allowed" style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.06);">›</span>
    @endif
</nav>
@endif
