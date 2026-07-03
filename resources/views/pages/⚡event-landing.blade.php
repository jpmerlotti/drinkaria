<?php

use App\Models\Event;
use Illuminate\Support\Carbon;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;

new #[Layout('layouts.app')] class extends Component {
    public $name = '';
    public $email = '';
    public $phone = '';
    
    // Dates pool
    public $selectedDates = [];
    
    // Hosting
    public $offersHosting = false;
    public $hostingAddress = '';
    public $hostingCapacity = '';
    
    // Private event request
    public $requestedDate = '';
    public $requestedDetails = '';
    
    public $submitted = false;
    public $activeTab = 'waitlist'; // waitlist, date_pool, request

    #[Computed]
    public function event()
    {
        return Event::where('is_active', true)->first();
    }

    #[Computed]
    public function poolDates()
    {
        $dates = [];
        $current = now();
        
        for ($i = 0; $i < 30; $i++) {
            $day = $current->copy()->addDays($i);
            if ($day->isFriday() || $day->isSaturday()) {
                $dates[] = [
                    'value' => $day->format('Y-m-d'),
                    'label' => Carbon::parse($day)->translatedFormat('l, d \d\e F')
                ];
            }
        }
        return $dates;
    }

    public function submitProposal()
    {
        $this->validate([
            'name' => 'required|min:3',
            'email' => 'nullable|email',
            'phone' => 'nullable|min:8',
        ]);
        
        \App\Models\InterestProposal::create([
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'voted_dates' => $this->activeTab === 'date_pool' ? $this->selectedDates : null,
            'offers_hosting' => $this->activeTab === 'date_pool' ? $this->offersHosting : false,
            'hosting_address' => ($this->activeTab === 'date_pool' && $this->offersHosting) ? $this->hostingAddress : null,
            'hosting_capacity' => ($this->activeTab === 'date_pool' && $this->offersHosting) ? (int)$this->hostingCapacity : null,
            'is_event_request' => $this->activeTab === 'request',
            'requested_event_date' => $this->activeTab === 'request' && $this->requestedDate ? $this->requestedDate : null,
            'requested_event_details' => $this->activeTab === 'request' ? $this->requestedDetails : null,
        ]);
        
        $this->reset([
            'name', 'email', 'phone', 'selectedDates', 'offersHosting', 
            'hostingAddress', 'hostingCapacity', 'requestedDate', 'requestedDetails'
        ]);
        
        $this->submitted = true;
    }
}; ?>

<div class="min-h-screen bg-[var(--bg)] text-[var(--text)] font-sans transition-colors duration-300 selection:bg-amber-200 dark:selection:bg-amber-500/30 selection:text-stone-900 dark:selection:text-amber-200 overflow-x-hidden">
    <!-- Theme Toggle -->
    <x-drinkaria.theme-toggle />

    <!-- Hero Section -->
    <section class="relative h-screen flex items-center justify-center overflow-hidden">
        <div class="absolute inset-0 z-0">
            <img src="/home/jpmerlotti/.gemini/antigravity/brain/dd4bcfbb-f7c9-4a26-a343-5eaa3581da71/drinkaria_hero_bg_1778466425553.png" 
                 class="w-full h-full object-cover opacity-15 dark:opacity-40 scale-110 animate-subtle-zoom transition-opacity duration-500" alt="Drinkaria Hero">
            <div class="absolute inset-0 bg-gradient-to-b from-stone-100/20 via-stone-100/60 to-stone-100 dark:from-stone-950/20 dark:via-stone-950/60 dark:to-stone-950 transition-all duration-500"></div>
        </div>

        <div class="relative z-10 text-center px-6 max-w-4xl" x-data="{ show: false }" x-init="setTimeout(() => show = true, 100)">
            <div x-show="show" x-transition:enter="transition ease-out duration-1000" x-transition:enter-start="opacity-0 translate-y-10"
                 class="inline-block px-6 py-2 rounded-full border border-amber-500/30 bg-amber-500/10 text-amber-600 dark:text-amber-500 text-sm font-black uppercase tracking-[0.3em] mb-8 backdrop-blur-md">
                Atmosfera Premium • Mixologia Exclusiva
            </div>
            
            <h1 x-show="show" x-transition:enter="transition ease-out duration-1000 delay-300" x-transition:enter-start="opacity-0 translate-y-10"
                class="text-7xl md:text-9xl font-black tracking-tighter mb-8 leading-none text-stone-900 dark:text-stone-55">
                DRINK<span class="text-amber-500 italic">ARIA</span>
            </h1>

            <p x-show="show" x-transition:enter="transition ease-out duration-1000 delay-500" x-transition:enter-start="opacity-0"
               class="text-xl md:text-2xl text-stone-600 dark:text-stone-400 font-light mb-12 leading-relaxed max-w-2xl mx-auto">
                Onde a sofisticação encontra a <span class="text-stone-900 dark:text-stone-200 font-medium italic">alta coquetelaria</span> para criar momentos memoráveis.
            </p>

            <div x-show="show" x-transition:enter="transition ease-out duration-1000 delay-700">
                @if($this->event)
                    <a href="/rsvp" class="inline-flex items-center justify-center px-12 py-6 rounded-2xl bg-amber-500 hover:bg-amber-600 text-stone-950 font-black text-xl transition-all shadow-2xl shadow-amber-500/30 dark:shadow-amber-500/10 active:scale-95 group">
                        Confirmar Presença
                        <span class="ml-4 group-hover:translate-x-2 transition-transform">✨</span>
                    </a>
                @else
                    <a href="#central-interesse" class="inline-flex items-center justify-center px-12 py-6 rounded-2xl bg-stone-900 dark:bg-white text-white dark:text-stone-950 font-black text-xl transition-all hover:bg-stone-850 dark:hover:bg-stone-200 active:scale-95 group shadow-xl">
                        Planejar Próximo Evento
                        <span class="ml-4 group-hover:translate-y-1 transition-transform">↓</span>
                    </a>
                @endif
            </div>
        </div>

        <!-- Scroll Indicator -->
        <div class="absolute bottom-10 left-1/2 -translate-x-1/2 animate-bounce opacity-30">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path></svg>
        </div>
    </section>

    <!-- The Story Section -->
    <section class="py-32 px-6 relative">
        <div class="max-w-7xl mx-auto">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-20 items-center">
                <div class="space-y-8">
                    <h2 class="text-5xl md:text-6xl font-black tracking-tight leading-none text-stone-900 dark:text-stone-55">
                        Mais que um Bar,<br>
                        <span class="text-amber-500">Um Legado.</span>
                    </h2>
                    <div class="space-y-6 text-stone-600 dark:text-stone-400 text-lg leading-relaxed font-light">
                        <p>
                            A Drinkaria nasceu de uma inquietação: por que os melhores coquetéis precisam ser servidos em ambientes comuns? Buscamos o equilíbrio perfeito entre a sofisticação contemporânea e a precisão da mixologia clássica.
                        </p>
                        <p>
                            Aqui, cada drink conta uma história. Desde o amargor profundo de um Negroni envelhecido até a suavidade cítrica de uma criação autoral, cada detalhe é gedacht para quem não aceita nada menos que o <span class="italic text-stone-900 dark:text-stone-200 font-medium">premium</span>.
                        </p>
                        <div class="grid grid-cols-2 gap-8 pt-6">
                            <div>
                                <span class="text-4xl font-black text-stone-900 dark:text-white block mb-2">12+</span>
                                <span class="text-xs uppercase tracking-widest font-bold text-amber-600 dark:text-amber-500">Drinks Autorais</span>
                            </div>
                            <div>
                                <span class="text-4xl font-black text-stone-900 dark:text-white block mb-2">∞</span>
                                <span class="text-xs uppercase tracking-widest font-bold text-amber-600 dark:text-amber-500">Histórias Vividas</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="relative">
                    <div class="aspect-square rounded-[3rem] overflow-hidden border border-stone-200 dark:border-stone-800 shadow-2xl relative z-10 bg-stone-100 dark:bg-stone-900">
                        <img src="/home/jpmerlotti/.gemini/antigravity/brain/dd4bcfbb-f7c9-4a26-a343-5eaa3581da71/drinkaria_hero_bg_1778466425553.png" 
                             class="w-full h-full object-cover hover:scale-110 transition-transform duration-700 opacity-90 dark:opacity-75" alt="Drinkaria Atmosphere">
                    </div>
                    <!-- Decorative element -->
                    <div class="absolute -top-10 -right-10 w-64 h-64 bg-amber-500/10 rounded-full blur-3xl -z-0"></div>
                    <div class="absolute -bottom-10 -left-10 w-64 h-64 bg-stone-500/10 rounded-full blur-3xl -z-0"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- The Drinks Showcase -->
    <section class="py-32 px-6 bg-stone-100/50 dark:bg-stone-900/30 border-y border-stone-200/50 dark:border-stone-900/50">
        <div class="max-w-7xl mx-auto text-center mb-20">
            <h2 class="text-4xl md:text-5xl font-black mb-6 text-stone-900 dark:text-white">Experiência Sensorial</h2>
            <p class="text-stone-600 dark:text-stone-400 max-w-xl mx-auto font-light">Uma prévia das criações exclusivas elaboradas para esta noite.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-7xl mx-auto">
            @foreach($this->event?->drinks->take(3) ?? \App\Models\Drink::take(3)->get() as $drink)
                <div class="glass p-8 rounded-[2.5rem] hover:border-amber-500/30 transition-all duration-300 group">
                    <div class="text-5xl mb-6 transform group-hover:scale-110 transition-transform">🍸</div>
                    <h3 class="text-2xl font-black mb-4 text-stone-900 dark:text-stone-100">{{ $drink->name }}</h3>
                    <p class="text-stone-600 dark:text-stone-400 text-sm leading-relaxed mb-6 italic">{{ $drink->ingredients ?? $drink->description }}</p>
                    <span class="inline-block px-3 py-1 rounded-full bg-amber-500/10 text-amber-600 dark:text-amber-500 text-[10px] font-black uppercase tracking-widest border border-amber-500/20">
                        {{ $drink->base_spirit ?? 'Signature' }}
                    </span>
                </div>
            @endforeach
        </div>
    </section>

    @if(!$this->event)
        <!-- Central de Interesse Section -->
        <section id="central-interesse" class="py-32 px-6 bg-stone-100/30 dark:bg-stone-900/10 border-b border-stone-200/50 dark:border-stone-900/50">
            <div class="max-w-4xl mx-auto">
                <div class="text-center mb-16">
                    <h2 class="text-4xl md:text-5xl font-black mb-6 text-stone-900 dark:text-white">Central de Co-Criação</h2>
                    <p class="text-stone-600 dark:text-stone-400 max-w-xl mx-auto font-light">Não temos um evento agendado no momento, mas queremos planejar o próximo com você. Escolha uma das opções abaixo e faça parte do processo.</p>
                </div>

                @if ($submitted)
                    <div class="glass p-12 rounded-[3rem] text-center border-emerald-500/20 bg-emerald-500/5">
                        <div class="text-6xl mb-6">🎉</div>
                        <h3 class="text-3xl font-black mb-4 text-stone-900 dark:text-stone-50">Sua participação foi registrada!</h3>
                        <p class="text-stone-600 dark:text-stone-400 mb-8 font-light">Obrigado por ajudar a co-criar a Drinkaria. Fique de olho no seu contato, avisaremos assim que tivermos novidades.</p>
                        <button wire:click="$set('submitted', false)" class="inline-flex items-center justify-center px-8 py-4 rounded-xl bg-amber-500 hover:bg-amber-600 text-stone-950 font-black text-sm transition-all active:scale-95">
                            Enviar outra sugestão
                        </button>
                    </div>
                @else
                    <!-- Tab Switcher -->
                    <div class="flex flex-wrap bg-stone-200/30 dark:bg-stone-900 p-1.5 rounded-2xl border border-stone-300/30 dark:border-stone-800 mb-12 max-w-2xl mx-auto">
                        <button type="button" wire:click="$set('activeTab', 'waitlist')" 
                                class="flex-1 min-w-[150px] py-3.5 rounded-xl text-xs font-black uppercase tracking-wider transition-all duration-300 {{ $activeTab === 'waitlist' ? 'bg-amber-500 text-stone-950 shadow-md' : 'text-stone-500 dark:text-stone-400 hover:text-stone-900 dark:hover:text-stone-200' }}">
                            🔔 Lista de Espera
                        </button>
                        <button type="button" wire:click="$set('activeTab', 'date_pool')" 
                                class="flex-1 min-w-[150px] py-3.5 rounded-xl text-xs font-black uppercase tracking-wider transition-all duration-300 {{ $activeTab === 'date_pool' ? 'bg-amber-500 text-stone-950 shadow-md' : 'text-stone-500 dark:text-stone-400 hover:text-stone-900 dark:hover:text-stone-200' }}">
                            📅 Datas & Casa
                        </button>
                        <button type="button" wire:click="$set('activeTab', 'request')" 
                                class="flex-1 min-w-[150px] py-3.5 rounded-xl text-xs font-black uppercase tracking-wider transition-all duration-300 {{ $activeTab === 'request' ? 'bg-amber-500 text-stone-950 shadow-md' : 'text-stone-500 dark:text-stone-400 hover:text-stone-900 dark:hover:text-stone-200' }}">
                            🍸 Solicitar o Bar
                        </button>
                    </div>

                    <!-- Main Form Container -->
                    <form wire:submit="submitProposal" class="glass p-8 md:p-12 rounded-[3rem] border border-stone-200 dark:border-stone-800 space-y-8">
                        
                        <!-- Basic Info (Required for all tabs) -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-semibold text-stone-600 dark:text-stone-400 mb-2.5 ml-1">Como devemos te chamar?</label>
                                <input type="text" wire:model="name" required 
                                       class="w-full bg-stone-50/50 dark:bg-stone-800/30 border border-stone-200 dark:border-stone-800 rounded-xl px-5 py-3.5 focus:ring-4 focus:ring-amber-100 dark:focus:ring-amber-900/30 focus:border-amber-300 outline-none transition-all placeholder:text-stone-400 text-[var(--text)]"
                                       placeholder="Seu nome completo">
                                @error('name') <span class="text-red-500 text-xs mt-2 ml-1 block">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-stone-600 dark:text-stone-400 mb-2.5 ml-1">E-mail para avisos</label>
                                <input type="email" wire:model="email" 
                                       class="w-full bg-stone-50/50 dark:bg-stone-800/30 border border-stone-200 dark:border-stone-800 rounded-xl px-5 py-3.5 focus:ring-4 focus:ring-amber-100 dark:focus:ring-amber-900/30 focus:border-amber-300 outline-none transition-all placeholder:text-stone-400 text-[var(--text)]"
                                       placeholder="nome@provedor.com">
                                @error('email') <span class="text-red-500 text-xs mt-2 ml-1 block">{{ $message }}</span> @enderror
                            </div>
                            <div class="col-span-full">
                                <label class="block text-sm font-semibold text-stone-600 dark:text-stone-400 mb-2.5 ml-1">Telefone / WhatsApp</label>
                                <input type="text" wire:model="phone" 
                                       class="w-full bg-stone-50/50 dark:bg-stone-800/30 border border-stone-200 dark:border-stone-800 rounded-xl px-5 py-3.5 focus:ring-4 focus:ring-amber-100 dark:focus:ring-amber-900/30 focus:border-amber-300 outline-none transition-all placeholder:text-stone-400 text-[var(--text)]"
                                       placeholder="(00) 99999-9999">
                                @error('phone') <span class="text-red-500 text-xs mt-2 ml-1 block">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <!-- TAB 1: WAITLIST -->
                        <div x-show="$wire.activeTab === 'waitlist'" x-transition class="space-y-6">
                            <div class="p-5 rounded-2xl bg-amber-500/5 border border-amber-500/10 text-stone-600 dark:text-stone-400 text-sm leading-relaxed">
                                🔔 <strong>Sobre a Lista de Espera:</strong> Ao cadastrar seu nome e contato, você entra na nossa lista de prioridade. Assim que abrirmos a agenda do próximo encontro da Drinkaria, você receberá um link exclusivo de RSVP em primeira mão no seu e-mail ou WhatsApp.
                            </div>
                        </div>

                        <!-- TAB 2: DATE POOL & HOSTING -->
                        <div x-show="$wire.activeTab === 'date_pool'" x-transition class="space-y-8">
                            <div class="border-t border-stone-200/50 dark:border-stone-800/50 pt-8">
                                <label class="block text-sm font-semibold text-stone-600 dark:text-stone-400 mb-4 ml-1">Quais datas você tem interesse e disponibilidade para comparecer?</label>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    @foreach($this->poolDates as $d)
                                        <label class="cursor-pointer group flex items-center p-4 rounded-xl bg-stone-50/50 dark:bg-stone-800 border border-stone-200 dark:border-stone-800 hover:border-amber-300 transition-all">
                                            <input type="checkbox" value="{{ $d['value'] }}" wire:model="selectedDates"
                                                   class="w-5 h-5 rounded border-stone-300 text-amber-500 focus:ring-amber-200 cursor-pointer mr-4">
                                            <span class="text-sm font-medium text-stone-700 dark:text-stone-300 group-hover:text-amber-500 transition-colors capitalize">{{ $d['label'] }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Oferecer Casa sub-form -->
                            <div class="border-t border-stone-200/50 dark:border-stone-800/50 pt-8 space-y-6">
                                <label class="cursor-pointer group flex items-center p-5 rounded-2xl bg-amber-500/5 border border-amber-500/10 hover:border-amber-500/30 transition-all">
                                    <input type="checkbox" wire:model.live="offersHosting"
                                           class="w-6 h-6 rounded border-stone-300 text-amber-500 focus:ring-amber-200 cursor-pointer mr-4">
                                    <div>
                                        <span class="block text-base font-bold text-stone-800 dark:text-stone-205 group-hover:text-amber-500 transition-colors">🏡 Oferecer minha casa / espaço</span>
                                        <span class="block text-sm text-stone-500 dark:text-stone-400 mt-1">Quer sediar o próximo encontro e receber os amigos com estilo?</span>
                                    </div>
                                </label>

                                <div x-show="$wire.offersHosting" x-collapse x-transition class="space-y-6 pl-4 border-l-2 border-amber-500/20">
                                    <div>
                                        <label class="block text-sm font-semibold text-stone-600 dark:text-stone-400 mb-2.5 ml-1">Endereço da Residência / Espaço</label>
                                        <input type="text" wire:model="hostingAddress"
                                               class="w-full bg-stone-50/50 dark:bg-stone-800/30 border border-stone-200 dark:border-stone-800 rounded-xl px-5 py-3.5 focus:ring-4 focus:ring-amber-100 dark:focus:ring-amber-900/30 focus:border-amber-300 outline-none transition-all placeholder:text-stone-400 text-[var(--text)]"
                                               placeholder="Rua, Número, Bairro - Cidade">
                                        @error('hostingAddress') <span class="text-red-500 text-xs mt-2 ml-1 block">{{ $message }}</span> @enderror
                                    </div>
                                    <div>
                                        <label class="block text-sm font-semibold text-stone-600 dark:text-stone-400 mb-2.5 ml-1">Capacidade de Convidados</label>
                                        <input type="number" wire:model="hostingCapacity" min="1"
                                               class="w-full bg-stone-50/50 dark:bg-stone-800/30 border border-stone-200 dark:border-stone-800 rounded-xl px-5 py-3.5 focus:ring-4 focus:ring-amber-100 dark:focus:ring-amber-900/30 focus:border-amber-300 outline-none transition-all placeholder:text-stone-400 text-[var(--text)]"
                                               placeholder="Ex: 15">
                                        @error('hostingCapacity') <span class="text-red-500 text-xs mt-2 ml-1 block">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- TAB 3: REQUEST THE BAR -->
                        <div x-show="$wire.activeTab === 'request'" x-transition class="space-y-6">
                            <div class="p-5 rounded-2xl bg-amber-500/5 border border-amber-500/10 text-stone-600 dark:text-stone-400 text-sm leading-relaxed mb-6">
                                🍸 <strong>Solicite a Drinkaria no seu Evento:</strong> Vai fazer um aniversário, recepção ou comemoração privada? Solicite a estrutura do nosso bar e mixologistas para servir seus convidados em grande estilo.
                            </div>
                            
                            <div class="grid grid-cols-1 gap-6">
                                <div>
                                    <label class="block text-sm font-semibold text-stone-600 dark:text-stone-400 mb-2.5 ml-1">Data Pretendida do Evento</label>
                                    <input type="date" wire:model="requestedDate"
                                           class="w-full bg-stone-50/50 dark:bg-stone-800/30 border border-stone-200 dark:border-stone-800 rounded-xl px-5 py-3.5 focus:ring-4 focus:ring-amber-100 dark:focus:ring-amber-900/30 focus:border-amber-300 outline-none transition-all placeholder:text-stone-400 text-[var(--text)]">
                                    @error('requestedDate') <span class="text-red-500 text-xs mt-2 ml-1 block">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block text-sm font-semibold text-stone-600 dark:text-stone-400 mb-2.5 ml-1">Detalhes do Evento (Número de convidados, tipo do evento, etc.)</label>
                                    <textarea wire:model="requestedDetails" rows="4"
                                              class="w-full bg-stone-50/50 dark:bg-stone-800/30 border border-stone-200 dark:border-stone-800 rounded-xl px-5 py-3.5 focus:ring-4 focus:ring-amber-100 dark:focus:ring-amber-900/30 focus:border-amber-300 outline-none transition-all placeholder:text-stone-400 text-[var(--text)]"
                                              placeholder="Descreva brevemente o seu evento..."></textarea>
                                    @error('requestedDetails') <span class="text-red-500 text-xs mt-2 ml-1 block">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="pt-6 border-t border-stone-200/50 dark:border-stone-800/50 flex justify-end">
                            <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center px-10 py-5 rounded-2xl bg-amber-500 hover:bg-amber-600 text-stone-950 font-black text-base transition-all shadow-xl shadow-amber-500/20 active:scale-[0.98] group">
                                Confirmar Envio
                                <span class="ml-3 group-hover:translate-x-1 transition-transform">✨</span>
                            </button>
                        </div>

                    </form>
                @endif
            </div>
        </section>
    @endif

    <!-- Footer -->
    <footer class="py-16 px-6 border-t border-stone-200/50 dark:border-stone-800/50 bg-stone-100/20 dark:bg-stone-950/20">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="text-2xl font-black tracking-tighter">
                DRINK<span class="text-amber-500 italic">ARIA</span>
            </div>
            <div class="text-stone-500 dark:text-stone-400 text-sm font-light">
                &copy; {{ now()->year }} Drinkaria. Todos os direitos reservados.
            </div>
        </div>
    </footer>
</div>
