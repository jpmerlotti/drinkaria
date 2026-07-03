<div class="fixed top-6 right-6 z-50">
    <button @click="toggleTheme()"
        class="glass p-4 rounded-2xl flex items-center gap-3 transition-all active:scale-90 group">
        <span x-show="!darkMode" class="text-xl">🌙</span>
        <span x-show="darkMode" class="text-xl">☀️</span>
        <span class="text-xs font-black uppercase tracking-widest hidden sm:block">
            <span x-show="!darkMode">Modo Escuro</span>
            <span x-show="darkMode">Modo Claro</span>
        </span>
    </button>
</div>

