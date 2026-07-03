@props(['event', 'date'])

<header class="text-center mb-12 sm:mb-20">
    <div class="flex justify-center mb-6">
        <div class="relative">
            <div class="absolute -inset-4 bg-amber-500/20 blur-2xl rounded-full"></div>
            <img src="https://drinkaria.com.br/wp-content/uploads/2024/02/cropped-logo-horizontal-branco.png"
                class="h-16 sm:h-24 relative invert dark:invert-0 transition-all duration-700" alt="Drinkaria">
        </div>
    </div>

    <div class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-amber-500/10 text-amber-600 dark:text-amber-400 border border-amber-500/20 mb-8 backdrop-blur-md animate-bounce">
        <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
        <span class="text-[10px] font-black uppercase tracking-[0.2em]">{{ $event->location }}</span>
    </div>

    <h1 class="text-5xl sm:text-8xl font-black mb-6 tracking-tighter font-outfit">
        <span class="block opacity-90 text-stone-900 dark:text-white">{{ $event->title }}</span>
        <span class="block bg-gradient-to-r from-amber-500 to-amber-700 bg-clip-text text-transparent">RSVP</span>
    </h1>

    <p class="text-stone-500 dark:text-stone-400 font-medium text-lg sm:text-xl max-w-xl mx-auto leading-relaxed">
        {{ $date }} • <span class="text-amber-600 dark:text-amber-500 font-bold">19:00</span>
    </p>
</header>
