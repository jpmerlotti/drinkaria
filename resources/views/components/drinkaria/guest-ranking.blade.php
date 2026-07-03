@props(['ranking'])

<section class="glass p-10 rounded-[3.5rem] mb-12 relative overflow-hidden group">
    <div class="absolute top-0 right-0 p-8 opacity-[0.03] group-hover:opacity-[0.07] transition-opacity">
        <span class="text-9xl">🏆</span>
    </div>

    <h3 class="text-xl font-black text-stone-900 dark:text-white mb-12 flex items-center gap-4 font-outfit uppercase tracking-[0.2em]">
        <span class="w-8 h-1 bg-amber-500 rounded-full"></span>
        Top Drinks
    </h3>

    <div class="grid grid-cols-2 gap-4">
        @foreach ($ranking->take(4) as $index => $drink)
            <div class="p-6 bg-white/40 dark:bg-stone-800/40 rounded-3xl border border-stone-100/50 dark:border-stone-700/50 flex flex-col gap-2 group/item hover:bg-amber-500 transition-all duration-500">
                <span class="text-xs font-black text-amber-600 dark:text-amber-500 group-hover/item:text-white uppercase tracking-tighter">#{{ $index + 1 }}</span>
                <span class="font-black text-stone-900 dark:text-white group-hover/item:text-white truncate">{{ $drink->name }}</span>
                <span class="text-[10px] font-bold text-stone-400 dark:text-stone-500 group-hover/item:text-white/80 uppercase">{{ $drink->guests_count }} pedidos</span>
            </div>
        @endforeach
    </div>
</section>
