@props(['convidados'])

<section class="glass p-10 rounded-[3.5rem]">
    <h3 class="text-xl font-black text-stone-900 dark:text-white mb-12 flex items-center gap-4 font-outfit uppercase tracking-[0.2em]">
        <span class="w-8 h-1 bg-amber-500 rounded-full"></span>
        Mural de Ideias
    </h3>
    <div class="space-y-6">
        @forelse ($convidados->whereNotNull('snack_suggestion')->take(5) as $c)
            <div class="p-8 bg-white/60 dark:bg-stone-800/60 rounded-[2.5rem] border border-stone-100/50 dark:border-stone-700/50 shadow-sm relative group hover:scale-[1.03] hover:shadow-xl transition-all duration-500">
                <div class="absolute -top-4 -left-3 bg-white dark:bg-stone-800 rounded-2xl w-10 h-10 flex items-center justify-center shadow-xl text-xl border border-stone-50 dark:border-stone-700 group-hover:rotate-12 transition-transform">🧀</div>
                <p class="text-sm text-stone-600 dark:text-stone-300 font-medium leading-relaxed italic opacity-90">"{{ $c->snack_suggestion }}"</p>
                <div class="mt-6 pt-4 border-t border-stone-100/50 dark:border-stone-800/50 flex justify-between items-center">
                    <span class="text-[10px] font-black text-amber-600 dark:text-amber-500 uppercase tracking-widest">{{ $c->name }}</span>
                </div>
            </div>
        @empty
            <div class="text-center py-12 opacity-30">
                <span class="text-5xl block mb-6 grayscale hover:grayscale-0 transition-all duration-700">🥣</span>
                <p class="text-xs text-stone-400 font-bold uppercase tracking-widest">O mural está vazio...</p>
            </div>
        @endforelse
    </div>
</section>
