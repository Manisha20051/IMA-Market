@php
    $productCount = $stall->products_count ?? $stall->products()->marketplaceVisible()->count();
@endphp
<a href="{{ route('stalls.show', $stall->slug) }}" class="group block overflow-hidden rounded-2xl border border-white/10 bg-white/[0.03] transition duration-300 hover:-translate-y-1 hover:border-amber-400/40 hover:shadow-lg hover:shadow-amber-500/10">
    <div class="relative aspect-[16/9] overflow-hidden bg-slate-900">
        @if($stall->banner_url)
            <img src="{{ $stall->banner_url }}" alt="{{ $stall->name }}" class="h-full w-full object-cover opacity-70 transition duration-500 group-hover:scale-105" loading="lazy">
        @elseif($stall->shop_photo_url)
            <img src="{{ $stall->shop_photo_url }}" alt="{{ $stall->name }}" class="h-full w-full object-cover opacity-70 transition duration-500 group-hover:scale-105" loading="lazy">
        @else
            <div class="flex h-full items-center justify-center bg-gradient-to-br from-amber-500/20 to-cyan-500/10">
                <span class="text-4xl font-black text-white/30">{{ strtoupper(substr($stall->name, 0, 1)) }}</span>
            </div>
        @endif
        <div class="absolute inset-0 bg-gradient-to-t from-black via-black/40 to-transparent"></div>
        @if($stall->verified)
        <span class="absolute right-3 top-3 inline-flex items-center gap-1 rounded-full border border-emerald-400/40 bg-emerald-500/20 px-2 py-1 text-[10px] font-bold uppercase tracking-wide text-emerald-300">
            ✓ Verified
        </span>
        @endif
    </div>
    <div class="p-4">
        <div class="flex items-start gap-3">
            <div class="flex h-11 w-11 shrink-0 items-center justify-center overflow-hidden rounded-xl border border-white/10 bg-slate-800">
                @if($stall->logo_url)
                    <img src="{{ $stall->logo_url }}" alt="" class="h-full w-full object-cover">
                @else
                    <span class="text-lg font-black text-amber-300">{{ strtoupper(substr($stall->name, 0, 1)) }}</span>
                @endif
            </div>
            <div class="min-w-0 flex-1">
                <h3 class="truncate font-bold text-white group-hover:text-amber-200">{{ $stall->name }}</h3>
                <p class="text-xs text-gray-500">{{ $stall->category }}</p>
            </div>
        </div>
        <p class="mt-3 line-clamp-2 text-xs text-gray-400">{{ Str::limit($stall->description, 90) }}</p>
        <p class="mt-2 text-xs text-amber-200/80">★ {{ number_format($stall->rating, 1) }} · {{ $productCount }} products</p>
    </div>
</a>
