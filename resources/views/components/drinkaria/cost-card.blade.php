@props(['event', 'count'])

<section class="relative group/amount overflow-hidden rounded-[3.5rem] bg-gradient-to-br from-stone-900 via-stone-800 to-black dark:from-amber-600 dark:via-amber-700 dark:to-amber-900 p-12 text-center shadow-2xl transition-all duration-700 hover:scale-[1.02] hover:shadow-amber-500/20 mb-12">
    <div class="absolute top-0 left-0 w-full h-full bg-[radial-gradient(circle_at_50%_-20%,rgba(245,158,11,0.15),transparent)] pointer-events-none"></div>
    
    <div class="relative z-10">
        <h3 class="text-xs font-black text-amber-500 dark:text-white/80 mb-6 uppercase tracking-[0.3em]">Rateio Justo</h3>
        <div class="flex flex-col gap-2">
            <span class="text-5xl font-black font-outfit tracking-tighter text-white group-hover/amount:scale-110 block transition-transform drop-shadow-[0_0_15px_rgba(255,255,255,0.3)]">
                R$ {{ number_format($count > 0 ? $event->total_cost / $count : 0, 2, ',', '.') }}
            </span>
            <span class="text-[10px] font-bold text-stone-500 dark:text-white/60 uppercase tracking-widest">Valor por pessoa</span>
        </div>
    </div>
</section>
