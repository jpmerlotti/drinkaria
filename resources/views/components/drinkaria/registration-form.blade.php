@props(['event', 'drinks', 'selectedDrinks' => [], 'name' => '', 'petiscos' => ''])

<section class="glass p-8 sm:p-16 rounded-[4rem] relative overflow-hidden">
    <div class="absolute -top-24 -right-24 w-64 h-64 bg-amber-500/10 blur-[80px] rounded-full"></div>
    <div class="absolute -bottom-24 -left-24 w-64 h-64 bg-amber-500/5 blur-[80px] rounded-full"></div>

    <div class="relative z-10">
        <h2 class="text-3xl sm:text-4xl font-black mb-12 flex items-center font-outfit gap-4">
            <span class="w-12 h-1.5 rounded-full bg-amber-500 shadow-lg shadow-amber-500/20"></span>
            Sua Vaga no Bar
        </h2>

        <form wire:submit="confirmPresence" class="space-y-12">
            <!-- Name Input -->
            <div class="group relative">
                <label class="block text-[10px] font-black text-stone-500 dark:text-stone-400 mb-4 ml-2 uppercase tracking-[0.3em]">Identificação</label>
                <input type="text" wire:model="name" required
                    class="w-full input-premium rounded-[2rem] px-8 py-7 outline-none text-xl sm:text-3xl font-black placeholder:text-stone-300 dark:placeholder:text-stone-600 transition-all shadow-sm"
                    placeholder="Qual o seu nome?">
                @error('name') <span class="text-red-500 text-xs mt-3 ml-4 font-bold block">{{ $message }}</span> @enderror
            </div>

            <!-- Drinks Grid -->
            <div>
                <label class="block text-[10px] font-black text-stone-500 dark:text-stone-400 mb-8 ml-2 uppercase tracking-[0.3em]">O que vamos beber?</label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @foreach ($drinks as $drink)
                        <label class="relative cursor-pointer group/card">
                            <input type="checkbox" value="{{ $drink->id }}" wire:model="selectedDrinks" class="peer sr-only">
                            <div class="drink-card p-6 rounded-[2rem] border border-stone-100/50 dark:border-stone-700/50 bg-white/40 dark:bg-stone-800/40 peer-checked:bg-amber-500 peer-checked:border-amber-600 transition-all duration-500 group-hover/card:scale-[1.02]">
                                <div class="flex items-center gap-4">
                                    <div class="w-14 h-14 rounded-2xl bg-white dark:bg-stone-900 flex items-center justify-center text-2xl shadow-xl peer-checked:bg-white group-hover/card:rotate-6 transition-all">
                                        {{ $drink->icon ?? '🍸' }}
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <span class="block font-black text-lg text-stone-900 dark:text-white peer-checked:text-white truncate uppercase tracking-tight">
                                            {{ $drink->name }}
                                        </span>
                                        <span class="text-[10px] font-bold text-stone-400 dark:text-stone-500 peer-checked:text-white/70 uppercase">
                                            {{ $drink->base_spirit ?? 'Coquetel' }}
                                        </span>
                                    </div>
                                    <div class="w-6 h-6 rounded-full border-2 border-stone-200 dark:border-stone-700 peer-checked:border-white peer-checked:bg-white flex items-center justify-center transition-all">
                                        <div class="w-2 h-2 rounded-full bg-amber-500 opacity-0 peer-checked:opacity-100"></div>
                                    </div>
                                </div>
                            </div>
                        </label>
                    @endforeach
                </div>
                @error('selectedDrinks') <span class="text-red-500 text-xs mt-4 ml-4 font-bold block">{{ $message }}</span> @enderror
            </div>

            <!-- Snacks -->
            <div class="group relative">
                <label class="block text-[10px] font-black text-stone-500 dark:text-stone-400 mb-4 ml-2 uppercase tracking-[0.3em]">Sugestão de Petiscos</label>
                <textarea wire:model="petiscos"
                    class="w-full input-premium rounded-[2rem] px-8 py-6 outline-none text-lg font-medium placeholder:text-stone-300 dark:placeholder:text-stone-600 transition-all min-h-[120px] resize-none"
                    placeholder="Alguma ideia do que beliscar?"></textarea>
            </div>

            <button type="submit"
                class="w-full bg-stone-900 dark:bg-amber-500 hover:bg-black dark:hover:bg-amber-600 text-white font-black py-9 px-8 rounded-[2.5rem] text-xl uppercase tracking-[0.2em] transition-all active:scale-95 shadow-2xl shadow-amber-500/20 group overflow-hidden relative">
                <span class="relative z-10 flex items-center justify-center gap-3">
                    Confirmar Presença
                    <span class="group-hover:translate-x-2 transition-transform">🚀</span>
                </span>
                <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/10 to-transparent -translate-x-full group-hover:animate-shimmer"></div>
            </button>
        </form>
    </div>
</section>
