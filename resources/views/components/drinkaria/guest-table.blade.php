@props(['convidados'])

<section class="glass p-6 sm:p-10 rounded-[3.5rem]">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-6 mb-12">
        <h3 class="text-xl font-black text-stone-900 dark:text-white flex items-center gap-4 font-outfit uppercase tracking-[0.2em]">
            <span class="w-8 h-1 bg-amber-500 rounded-full"></span>
            Quem vai
        </h3>
        <span class="px-6 py-2 rounded-full bg-stone-900 dark:bg-white text-white dark:text-stone-950 text-[10px] font-black uppercase tracking-widest shadow-xl">
            {{ $convidados->count() }} Confirmados
        </span>
    </div>

    <div class="overflow-x-auto -mx-6 sm:mx-0">
        <table class="w-full text-left border-separate border-spacing-y-4">
            <thead>
                <tr class="text-[10px] font-black text-stone-400 uppercase tracking-[0.2em]">
                    <th class="px-8 pb-4">Convidado</th>
                    <th class="px-8 pb-4">Drinks Favoritos</th>
                </tr>
            </thead>
            <tbody class="text-sm">
                @foreach ($convidados as $c)
                    <tr class="group">
                        <td class="px-8 py-6 bg-white/40 dark:bg-stone-800/40 rounded-l-[2rem] border-y border-l border-stone-100/50 dark:border-stone-700/50">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-amber-100 to-amber-200 dark:from-stone-700 dark:to-stone-800 flex items-center justify-center text-xl shadow-inner group-hover:scale-110 transition-transform">
                                    👤
                                </div>
                                <div>
                                    <span class="block font-black text-stone-900 dark:text-white group-hover:text-amber-600 dark:group-hover:text-amber-500 transition-colors uppercase tracking-tight">{{ $c->name }}</span>
                                    <span class="text-[10px] text-stone-400 dark:text-stone-500 font-bold uppercase tracking-widest">Confirmado</span>
                                </div>
                            </div>
                        </td>
                        <td class="px-8 py-6 bg-white/40 dark:bg-stone-800/40 rounded-r-[2rem] border-y border-r border-stone-100/50 dark:border-stone-700/50">
                            <div class="flex flex-wrap gap-2">
                                @foreach ($c->drinks as $d)
                                    <span class="px-3 py-1 rounded-lg bg-amber-500/10 text-amber-600 dark:text-amber-500 text-[10px] font-black uppercase tracking-tighter border border-amber-500/20">
                                        {{ $d->name }}
                                    </span>
                                @endforeach
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>
