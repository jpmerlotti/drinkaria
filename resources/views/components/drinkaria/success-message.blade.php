<div class="fixed inset-0 z-[100] flex items-center justify-center p-6 backdrop-blur-2xl bg-white/40 dark:bg-black/60" x-transition>
    <div class="glass p-16 rounded-[4rem] text-center max-w-xl shadow-[0_0_100px_rgba(245,158,11,0.3)] border-amber-500/30 animate-in zoom-in duration-500">
        <div class="w-32 h-32 bg-amber-500 rounded-[2.5rem] flex items-center justify-center text-6xl mx-auto mb-10 shadow-2xl shadow-amber-500/40 animate-bounce">✨</div>
        <h2 class="text-5xl font-black mb-6 font-outfit text-stone-900 dark:text-white">Drinkaria Confirmada!</h2>
        <p class="text-stone-500 dark:text-stone-300 text-lg mb-10 leading-relaxed font-medium">Sua vaga no bar está garantida. Prepare o fígado e a animação!</p>
        <button @click="location.reload()"
            class="px-12 py-6 bg-stone-900 dark:bg-amber-500 text-white font-black rounded-3xl uppercase tracking-widest hover:scale-105 transition-transform shadow-xl">
            Entendido
        </button>
    </div>
</div>
