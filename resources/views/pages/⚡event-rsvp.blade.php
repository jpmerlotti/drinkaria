<?php

use App\Models\Drink;
use App\Models\Event;
use App\Models\Guest;
use Illuminate\Support\Carbon;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;

new #[Layout('layouts.app')] class extends Component {
    public $name;
    public $selectedDrinks = [];
    public $petiscos;
    public $success = false;

    #[Computed]
    public function event()
    {
        return Event::where('is_active', true)->first()
            ?? Event::where('is_finished', true)->latest()->first();
    }

    #[Computed]
    public function ranking()
    {
        $event = $this->event;
        if (!$event) return [];

        return Drink::whereHas('guests', fn($q) => $q->where('event_id', $event->id))
            ->withCount(['guests' => fn($q) => $q->where('event_id', $event->id)])
            ->orderBy('guests_count', 'desc')
            ->get();
    }

    #[Computed]
    public function convidados()
    {
        return $this->event?->guests()->latest()->with('drinks')->get() ?? collect();
    }

    #[Computed]
    public function eventFormatedDate()
    {
        $date = $this->event?->date;
        return $date ? Carbon::parse($date)->translatedFormat('d \d\e F \d\e Y') : '';
    }

    public function confirmPresence()
    {
        $this->validate([
            'name' => 'required|min:3',
            'selectedDrinks' => 'required|array|min:1',
        ]);

        $guest = Guest::create([
            'event_id' => $this->event->id,
            'name' => $this->name,
            'snack_suggestion' => $this->petiscos,
        ]);

        $guest->drinks()->sync($this->selectedDrinks);
        $this->reset(['name', 'selectedDrinks', 'petiscos']);
        $this->success = true;
    }
};
?>

<style>
    h1, h2, h3 { font-family: 'Outfit', sans-serif; }

    .glass {
        background: var(--card-bg);
        backdrop-filter: blur(12px);
        border: 1px solid var(--border);
        box-shadow: 0 10px 30px -10px rgba(0, 0, 0, 0.1);
    }

    .dark .glass {
        box-shadow: 0 10px 40px -15px rgba(245, 158, 11, 0.05);
    }

    .metallic {
        position: relative;
        border: 1px solid transparent;
        background-clip: padding-box;
    }

    .dark .metallic::after {
        content: "";
        position: absolute;
        inset: -1px;
        z-index: -1;
        background: linear-gradient(135deg, #F59E0B 0%, #78350F 50%, #F59E0B 100%);
        border-radius: inherit;
        opacity: 0.3;
    }

    .drink-card {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .drink-card:hover {
        transform: translateY(-4px);
        border-color: var(--primary);
        box-shadow: 0 15px 30px -10px rgba(245, 158, 11, 0.15);
    }

    [x-cloak] { display: none !important; }
</style>

<div class="min-h-screen pb-20">
    <!-- Simple Theme Toggle -->
    <div class="fixed top-6 right-6 z-50">
        <button @click="toggleTheme()" 
                class="w-12 h-12 glass rounded-full flex items-center justify-center hover:scale-110 transition-transform active:scale-95 shadow-lg">
            <span x-show="!darkMode" class="text-xl">🌙</span>
            <span x-show="darkMode" class="text-xl">☀️</span>
        </button>
    </div>

    <div class="max-w-7xl mx-auto px-6 py-16">
        @if (!$this->event)
            <div class="text-center py-20">
                <h1 class="text-4xl font-bold text-stone-400">O bar está fechado...</h1>
                <p class="mt-4 text-stone-500 italic">Nenhum evento ativo no momento.</p>
            </div>
        @elseif ($this->event->is_finished)
            <div class="max-w-3xl mx-auto py-12 px-6">
                <div class="glass metallic p-12 rounded-[3rem] text-center">
                    <div class="text-6xl mb-6">🥂</div>
                    <h1 class="text-4xl font-bold mb-4 tracking-tight">Obrigado pela presença!</h1>
                    <p class="text-stone-500 dark:text-stone-400 text-lg font-light mb-10">O evento <strong>{{ $this->event->title }}</strong> foi finalizado. Agora é hora de acertar as contas da noite.</p>
                    
                    <a href="/pagamento" class="inline-flex items-center justify-center px-10 py-5 rounded-2xl bg-amber-500 hover:bg-amber-600 text-white font-black text-xl transition-all shadow-xl shadow-amber-500/20 active:scale-95 group">
                        Ir para o Pagamento
                        <span class="ml-3 group-hover:translate-x-2 transition-transform">→</span>
                    </a>
                </div>
            </div>
        @else
            <!-- Header -->
            <header class="text-center mb-20">
                <div class="flex justify-center mb-6">
                    <img src="https://drinkaria.com.br/wp-content/uploads/2024/02/cropped-logo-horizontal-branco.png" 
                         alt="Drinkaria" 
                         class="h-20 invert dark:invert-0 transition-all duration-700">
                </div>
                <div class="inline-block px-4 py-1.5 rounded-full bg-amber-100 dark:bg-amber-900/30 text-amber-600 dark:text-amber-400 text-xs font-bold uppercase tracking-widest mb-6">
                    🍹 Evento Privado
                </div>
                <h1 class="text-5xl md:text-7xl font-black tracking-tighter mb-4">{{ $this->event->title }}</h1>
                <p class="text-stone-500 dark:text-stone-400 text-lg md:text-xl font-light mb-10 max-w-2xl mx-auto">Um cardápio curado para uma noite inesquecível.</p>

                <div class="flex flex-wrap justify-center gap-3 md:gap-4 text-sm font-medium">
                    <div class="flex items-center px-4 py-2.5 bg-white dark:bg-stone-800/50 rounded-2xl border border-stone-100 dark:border-stone-700/50 shadow-sm transition-transform hover:scale-105">
                        <span class="mr-2 opacity-70">📅</span>
                        <span class="text-stone-600 dark:text-stone-300">{{ $this->eventFormatedDate }}</span>
                    </div>
                    <div class="flex items-center px-4 py-2.5 bg-white dark:bg-stone-800/50 rounded-2xl border border-stone-100 dark:border-stone-700/50 shadow-sm transition-transform hover:scale-105">
                        <span class="mr-2 opacity-70">⏰</span>
                        <span class="text-stone-600 dark:text-stone-300">A partir das 20h</span>
                    </div>
                    <div class="flex items-center px-4 py-2.5 bg-white dark:bg-stone-800/50 rounded-2xl border border-stone-100 dark:border-stone-700/50 shadow-sm transition-transform hover:scale-105">
                        <span class="mr-2 opacity-70">📍</span>
                        <span class="text-stone-400 italic">{{ $this->event->location }}</span>
                    </div>
                </div>
            </header>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-10 lg:gap-16">
                <!-- Left Column -->
                <div class="lg:col-span-2 space-y-10">
                    @if ($success)
                        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)" 
                             class="p-5 rounded-2xl bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-100 dark:border-emerald-800 text-emerald-700 dark:text-emerald-400 flex items-center justify-between shadow-sm">
                            <span class="flex items-center">
                                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                Presença confirmada! Nos vemos em breve.
                            </span>
                            <button @click="show = false" class="hover:opacity-50 transition-opacity">&times;</button>
                        </div>
                    @endif

                    <section class="glass metallic p-6 md:p-10 rounded-[2rem] md:rounded-[3rem]">
                        <h2 class="text-2xl md:text-3xl font-bold mb-8 flex items-center">
                            <span class="mr-4 p-3 bg-amber-100 dark:bg-amber-900/40 rounded-2xl text-2xl shadow-inner">✍️</span> 
                            Participe da Festa
                        </h2>
                        
                        <form wire:submit="confirmPresence" class="space-y-10">
                            <div>
                                <label class="block text-sm font-semibold text-stone-600 dark:text-stone-400 mb-3 ml-1">Qual o seu nome?</label>
                                <input type="text" wire:model="name" required 
                                       class="w-full bg-white/50 dark:bg-stone-800/50 border border-stone-200 dark:border-stone-700 rounded-2xl px-6 py-4 focus:ring-4 focus:ring-amber-100 dark:focus:ring-amber-900/30 focus:border-amber-300 outline-none transition-all placeholder:text-stone-400 text-lg"
                                       placeholder="Ex: João Silva">
                                @error('name') <span class="text-red-500 text-xs mt-2 ml-2">{{ $message }}</span> @enderror
                            </div>

                            <div x-data="{ viewMode: 'cards' }">
                                <div class="flex items-center justify-between mb-6 ml-1">
                                    <label class="text-sm font-semibold text-stone-600 dark:text-stone-400">O que você vai beber hoje?</label>
                                    <div class="flex bg-stone-100 dark:bg-stone-800 p-1 rounded-xl border border-stone-200 dark:border-stone-700">
                                        <button type="button" @click="viewMode = 'list'" :class="viewMode === 'list' ? 'bg-white dark:bg-stone-700 shadow-sm text-amber-600' : 'text-stone-400'" class="px-3 py-1.5 rounded-lg text-xs font-bold transition-all">Lista</button>
                                        <button type="button" @click="viewMode = 'cards'" :class="viewMode === 'cards' ? 'bg-white dark:bg-stone-700 shadow-sm text-amber-600' : 'text-stone-400'" class="px-3 py-1.5 rounded-lg text-xs font-bold transition-all">Cards</button>
                                    </div>
                                </div>

                                <!-- List View -->
                                <div x-show="viewMode === 'list'" class="flex flex-col gap-3" x-transition>
                                    @foreach ($this->event->drinks as $drink)
                                        <label class="drink-card cursor-pointer group flex items-center p-5 rounded-2xl bg-white dark:bg-stone-800 border border-stone-100 dark:border-stone-700 hover:border-amber-300">
                                            <div class="mr-6 flex-shrink-0">
                                                <input type="checkbox" value="{{ $drink->id }}" wire:model="selectedDrinks"
                                                       class="w-6 h-6 rounded-lg border-stone-300 text-amber-500 focus:ring-amber-200 transition-all cursor-pointer">
                                            </div>
                                            <div class="flex-1 flex flex-col md:flex-row md:items-center justify-between gap-2">
                                                <div class="flex flex-col">
                                                    <span class="font-bold text-lg group-hover:text-amber-500 transition-colors tracking-tight">{{ $drink->name }}</span>
                                                    <p class="text-[11px] text-stone-400 leading-relaxed font-medium italic">
                                                        {{ $drink->ingredients }}
                                                    </p>
                                                </div>
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider border w-fit h-fit bg-amber-50 dark:bg-amber-900/30 text-amber-700 dark:text-amber-400 border-amber-200 dark:border-amber-800">
                                                    {{ $drink->base_spirit ?? 'Coquetel' }}
                                                </span>
                                            </div>
                                        </label>
                                    @endforeach
                                </div>

                                <!-- Card View -->
                                <div x-show="viewMode === 'cards'" class="grid grid-cols-1 sm:grid-cols-2 gap-4" x-transition>
                                    @foreach ($this->event->drinks as $drink)
                                        <label class="drink-card cursor-pointer group relative flex flex-col p-6 rounded-3xl bg-white dark:bg-stone-800 border border-stone-100 dark:border-stone-700 hover:border-amber-300 overflow-hidden"
                                               :class="{ 'ring-2 ring-amber-400 border-transparent bg-amber-50/30 dark:bg-amber-900/10': @js(in_array($drink->id, $selectedDrinks)) }">
                                            <div class="absolute top-4 right-4">
                                                <input type="checkbox" value="{{ $drink->id }}" wire:model="selectedDrinks"
                                                       class="w-5 h-5 rounded-md border-stone-300 text-amber-500 focus:ring-amber-200 transition-all cursor-pointer">
                                            </div>
                                            <div class="text-4xl mb-4 transform group-hover:scale-110 transition-transform duration-300">🍹</div>
                                            <div class="flex flex-col gap-1">
                                                <span class="font-bold text-lg group-hover:text-amber-500 transition-colors tracking-tight">{{ $drink->name }}</span>
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-lg text-[9px] font-bold uppercase tracking-wider border w-fit bg-amber-50 dark:bg-amber-900/30 text-amber-700 dark:text-amber-400 border-amber-100 dark:border-amber-800/50 mb-2">
                                                    {{ $drink->base_spirit ?? 'Coquetel' }}
                                                </span>
                                                <p class="text-[11px] text-stone-400 leading-relaxed font-medium line-clamp-3">
                                                    {{ $drink->ingredients }}
                                                </p>
                                            </div>
                                        </label>
                                    @endforeach
                                </div>
                                @error('selectedDrinks') <span class="text-red-500 text-xs mt-2 ml-2">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-stone-600 dark:text-stone-400 mb-3 ml-1">E que tal um petisqueiro?</label>
                                <textarea wire:model="petiscos" rows="3" 
                                          class="w-full bg-white/50 dark:bg-stone-800/50 border border-stone-200 dark:border-stone-700 rounded-2xl px-6 py-4 focus:ring-4 focus:ring-amber-100 dark:focus:ring-amber-900/30 focus:border-amber-300 outline-none transition-all placeholder:text-stone-400"
                                          placeholder="Além da batata-frita... o que combina com seu drink?"></textarea>
                            </div>

                            <button type="submit" class="w-full bg-amber-400 hover:bg-amber-500 text-white font-extrabold py-5 px-8 rounded-2xl transition-all shadow-lg shadow-amber-200 dark:shadow-none active:scale-[0.98] text-lg">
                                Confirmar Escolhas
                            </button>
                        </form>
                    </section>

                    <!-- Guest List -->
                    <section class="glass rounded-[2rem] md:rounded-[3rem] overflow-hidden" x-data="{ guestViewMode: 'list' }">
                        <div class="p-6 md:p-10 border-b border-stone-100 dark:border-stone-800/50 flex items-center justify-between">
                            <h2 class="text-xl md:text-2xl font-bold flex items-center">
                                <span class="mr-4 text-amber-500 animate-pulse">🥂</span> Lista de Presença
                            </h2>
                            <div class="flex bg-stone-100 dark:bg-stone-800 p-1 rounded-xl border border-stone-200 dark:border-stone-700">
                                <button type="button" @click="guestViewMode = 'list'" :class="guestViewMode === 'list' ? 'bg-white dark:bg-stone-700 shadow-sm text-amber-600' : 'text-stone-400'" class="px-3 py-1.5 rounded-lg text-xs font-bold transition-all">Lista</button>
                                <button type="button" @click="guestViewMode = 'cards'" :class="guestViewMode === 'cards' ? 'bg-white dark:bg-stone-700 shadow-sm text-amber-600' : 'text-stone-400'" class="px-3 py-1.5 rounded-lg text-xs font-bold transition-all">Cards</button>
                            </div>
                        </div>

                        <!-- Table View -->
                        <div x-show="guestViewMode === 'list'" class="overflow-x-auto" x-transition>
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-stone-50/50 dark:bg-stone-900/30 text-stone-400 text-[10px] uppercase font-black tracking-widest">
                                        <th class="px-6 md:px-10 py-5">Convidado</th>
                                        <th class="px-6 md:px-10 py-5">Drinks</th>
                                        <th class="px-6 md:px-10 py-5 hidden md:table-cell">Sugestão</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-stone-50 dark:divide-stone-800/50">
                                    @forelse ($this->convidados as $c)
                                        <tr class="hover:bg-amber-50/20 dark:hover:bg-amber-900/5 transition-colors group">
                                            <td class="px-6 md:px-10 py-6 font-bold group-hover:text-amber-600 transition-colors">{{ $c->name }}</td>
                                            <td class="px-6 md:px-10 py-6">
                                                <div class="flex flex-wrap gap-1.5">
                                                    @foreach ($c->drinks as $d)
                                                        <span class="px-2.5 py-1 rounded-lg text-[9px] font-black uppercase border bg-amber-50/50 dark:bg-amber-900/20 text-amber-700 dark:text-amber-400 border-amber-100 dark:border-amber-800/50">
                                                            {{ $d->name }}
                                                        </span>
                                                    @endforeach
                                                </div>
                                            </td>
                                            <td class="px-6 md:px-10 py-6 text-sm text-stone-500 italic max-w-xs truncate hidden md:table-cell" title="{{ $c->snack_suggestion }}">
                                                {{ $c->snack_suggestion ?: '-' }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="px-10 py-16 text-center text-stone-400 italic">Aguardando os primeiros convidados...</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <!-- Card View -->
                        <div x-show="guestViewMode === 'cards'" class="p-6 md:p-10 grid grid-cols-1 sm:grid-cols-2 gap-4" x-transition>
                            @forelse ($this->convidados as $c)
                                <div class="p-6 rounded-2xl bg-white dark:bg-stone-800 border border-stone-100 dark:border-stone-700 hover:border-amber-300 transition-all group">
                                    <div class="flex items-center gap-4 mb-4">
                                        <div class="w-12 h-12 rounded-xl bg-amber-100 dark:bg-amber-900/30 flex items-center justify-center text-xl shadow-inner">👤</div>
                                        <div>
                                            <div class="font-bold text-lg group-hover:text-amber-500 transition-colors">{{ $c->name }}</div>
                                            <div class="text-[10px] text-stone-400 font-bold uppercase tracking-widest">Convidado</div>
                                        </div>
                                    </div>
                                    <div class="flex flex-wrap gap-1.5 mb-4">
                                        @foreach ($c->drinks as $d)
                                            <span class="px-2.5 py-1 rounded-lg text-[9px] font-black uppercase border bg-amber-50/50 dark:bg-amber-900/20 text-amber-700 dark:text-amber-400 border-amber-100 dark:border-amber-800/50">
                                                {{ $d->name }}
                                            </span>
                                        @endforeach
                                    </div>
                                    @if($c->snack_suggestion)
                                        <div class="text-xs text-stone-500 italic bg-stone-50 dark:bg-stone-900/50 p-3 rounded-xl border border-stone-100 dark:border-stone-800/50">
                                            "{{ $c->snack_suggestion }}"
                                        </div>
                                    @endif
                                </div>
                            @empty
                                <div class="col-span-full py-10 text-center text-stone-400 italic">Aguardando os primeiros convidados...</div>
                            @endforelse
                        </div>
                    </section>
                </div>

                <!-- Right Column -->
                <div class="space-y-10">
                    <!-- Dashboard -->
                    <section class="glass metallic p-10 rounded-[2.5rem] bg-gradient-to-br from-white to-amber-50/30 dark:from-stone-800 dark:to-stone-900/50 border-amber-100 dark:border-amber-900/30">
                        <h3 class="text-xl font-bold mb-8 flex items-center">
                            <span class="mr-3 p-2 bg-white dark:bg-stone-700 rounded-xl shadow-sm text-lg">💸</span> Rateio do Evento
                        </h3>
                        <div class="space-y-5">
                            <div class="flex justify-between items-center p-5 bg-white/80 dark:bg-stone-800/80 rounded-2xl border border-stone-100 dark:border-stone-700">
                                <span class="text-stone-500 font-medium">Convidados</span>
                                <span class="text-2xl font-black">{{ $this->convidados->count() }}</span>
                            </div>
                            <div class="flex justify-between items-center p-5 bg-white/80 dark:bg-stone-800/80 rounded-2xl border border-stone-100 dark:border-stone-700">
                                <span class="text-stone-500 font-medium">Investimento</span>
                                <span class="text-xl font-bold text-stone-700 dark:text-stone-300">R$ {{ number_format($this->event->total_cost, 2, ',', '.') }}</span>
                            </div>
                            <div class="pt-4">
                                <div class="p-6 bg-amber-400 rounded-[2rem] text-center shadow-lg shadow-amber-200 dark:shadow-none">
                                    <span class="block text-[10px] text-white/80 uppercase font-black tracking-widest mb-2">Por Pessoa</span>
                                    <span class="text-4xl font-black text-white">R$ {{ number_format($this->convidados->count() > 0 ? $this->event->total_cost / $this->convidados->count() : 0, 2, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- Ranking -->
                    <section class="glass p-10 rounded-[2.5rem]">
                        <h3 class="text-xl font-bold mb-8 flex items-center">
                            <span class="mr-3 p-2 bg-white dark:bg-stone-700 rounded-xl shadow-sm text-lg">👑</span> Mais Pedidos
                        </h3>
                        <div class="space-y-6">
                            @php $max_votes = $this->ranking->max('guests_count') ?: 1; @endphp
                            @foreach ($this->ranking->take(5) as $drink)
                                <div class="group">
                                    <div class="flex justify-between items-end mb-2">
                                        <span class="font-bold text-sm">{{ $drink->name }}</span>
                                        <span class="text-amber-600 font-black text-[10px] bg-amber-50 dark:bg-amber-900/30 px-2 py-1 rounded-md">{{ $drink->guests_count }}</span>
                                    </div>
                                    <div class="w-full bg-stone-100 dark:bg-stone-700 rounded-full h-2.5 p-0.5">
                                        <div class="bg-amber-400 h-full rounded-full transition-all duration-1000 shadow-[0_0_8px_rgba(251,191,36,0.3)]" 
                                             style="width: {{ ($drink->guests_count / $max_votes) * 100 }}%"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </section>

                    <!-- Snacks -->
                    <section class="glass p-10 rounded-[2.5rem]">
                        <h3 class="text-xl font-bold mb-8 flex items-center">
                            <span class="mr-3 p-2 bg-white dark:bg-stone-700 rounded-xl shadow-sm text-lg">🍿</span> Sugestões da Galera
                        </h3>
                        <div class="space-y-4">
                            @forelse ($this->convidados->whereNotNull('snack_suggestion')->take(8) as $c)
                                <div class="p-5 bg-stone-50/50 dark:bg-stone-800/50 rounded-2xl border border-stone-100 dark:border-stone-700 text-sm text-stone-600 dark:text-stone-300 leading-relaxed relative overflow-hidden group">
                                    <div class="absolute left-0 top-0 w-1 h-full bg-amber-200"></div>
                                    <span class="relative z-10 font-medium">"{{ $c->snack_suggestion }}"</span>
                                    <div class="mt-2 text-[10px] font-black uppercase text-amber-600">— {{ $c->name }}</div>
                                </div>
                            @empty
                                <p class="text-sm text-stone-400 italic text-center py-4">Nenhuma ideia por enquanto...</p>
                            @endforelse
                        </div>
                    </section>
                </div>
            </div>
        @endif
    </div>

    <footer class="py-16 text-center text-stone-400 text-[10px] font-bold uppercase tracking-widest border-t border-stone-100 dark:border-stone-800 mt-20">
        <p>&copy; {{ date('Y') }} Drinkaria &bull; Viva com moderação</p>
    </footer>
</div>