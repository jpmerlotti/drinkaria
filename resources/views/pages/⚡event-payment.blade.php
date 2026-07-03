<?php

use App\Models\Event;
use App\Models\Guest;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;

new #[Layout('layouts.app')] class extends Component {
    public $quotas = 1;

    #[Computed]
    public function event()
    {
        return Event::where('is_finished', true)->latest()->first();
    }

    #[Computed]
    public function presentGuestsCount()
    {
        return $this->event ? $this->event->guests()->where('is_present', true)->count() : 0;
    }

    #[Computed]
    public function individualValue()
    {
        if (!$this->event || $this->presentGuestsCount() === 0) {
            return 0;
        }

        return $this->event->total_cost / $this->presentGuestsCount();
    }

    #[Computed]
    public function totalToPay()
    {
        return $this->individualValue() * $this->quotas;
    }

    #[Computed]
    public function pixCopiaECola()
    {
        if (!$this->event) return '';
        
        // Simple mock for Pix Copia e Cola for now
        // In a real app, we'd use a library to generate the CRC16 and EMV tag
        $value = number_format($this->totalToPay(), 2, '.', '');
        return "00020126360014BR.GOV.BCB.PIX0114{$this->event->pix_key}5204000053039865404{$value}5802BR5915{$this->event->pix_name}6009SAO PAULO62070503***6304";
    }
}; ?>

<div class="min-h-screen bg-stone-50 dark:bg-stone-950 text-stone-900 dark:text-stone-100 font-sans selection:bg-amber-200 selection:text-amber-900">
    <div class="max-w-3xl mx-auto px-6 py-16">
        @if (!$this->event)
            <div class="text-center py-20 glass rounded-[3rem] p-12">
                <div class="text-6xl mb-6">🏜️</div>
                <h1 class="text-4xl font-bold mb-4 tracking-tight text-stone-400">Nenhum acerto de contas pendente.</h1>
                <p class="text-stone-500 font-medium italic">O bar ainda está aberto ou todos os eventos foram quitados.</p>
                <a href="/" class="mt-8 inline-flex items-center text-amber-600 font-bold hover:underline">
                    ← Voltar para o início
                </a>
            </div>
        @else
            <header class="text-center mb-16">
                <div class="inline-block px-4 py-1.5 rounded-full bg-amber-100 dark:bg-amber-900/30 text-amber-600 dark:text-amber-400 text-xs font-bold uppercase tracking-widest mb-6">
                    💰 Acerto de Contas
                </div>
                <h1 class="text-5xl md:text-6xl font-black tracking-tighter mb-4">{{ $this->event->title }}</h1>
                <p class="text-stone-500 dark:text-stone-400 text-lg font-light max-w-2xl mx-auto">Obrigado pela presença! Aqui está o rateio final da noite.</p>
            </header>

            <div class="grid grid-cols-1 gap-10">
                <!-- Payment Summary Card -->
                <section class="glass metallic p-8 md:p-12 rounded-[3rem] text-center">
                    <div class="mb-10">
                        <span class="text-stone-400 text-sm font-bold uppercase tracking-widest block mb-2">Valor por Pessoa</span>
                        <div class="text-6xl md:text-7xl font-black text-stone-900 dark:text-white flex items-center justify-center gap-2">
                            <span class="text-3xl text-amber-500">R$</span>
                            {{ number_format($this->individualValue(), 2, ',', '.') }}
                        </div>
                        <p class="mt-4 text-stone-500 text-sm italic">
                            Calculado sobre <span class="font-bold text-stone-700 dark:text-stone-300">{{ $this->presentGuestsCount() }} presentes</span>
                        </p>
                    </div>

                    <div class="max-w-xs mx-auto mb-10 space-y-4">
                        <label class="text-sm font-bold text-stone-600 dark:text-stone-400 block">Quantas cotas você deseja pagar?</label>
                        <div class="flex items-center justify-center gap-6">
                            <button wire:click="$set('quotas', Math.max(1, quotas - 1))" 
                                    class="w-12 h-12 rounded-2xl bg-stone-100 dark:bg-stone-800 flex items-center justify-center text-2xl font-bold hover:bg-stone-200 dark:hover:bg-stone-700 transition-colors">
                                -
                            </button>
                            <span class="text-4xl font-black text-amber-600 w-12">{{ $this->quotas }}</span>
                            <button wire:click="$set('quotas', quotas + 1)"
                                    class="w-12 h-12 rounded-2xl bg-stone-100 dark:bg-stone-800 flex items-center justify-center text-2xl font-bold hover:bg-stone-200 dark:hover:bg-stone-700 transition-colors">
                                +
                            </button>
                        </div>
                        <p class="text-[10px] text-stone-400 uppercase tracking-widest font-black">Cotas (Convites)</p>
                    </div>

                    <div class="border-t border-stone-100 dark:border-stone-800/50 pt-10 mb-10">
                        <span class="text-stone-400 text-xs font-bold uppercase tracking-widest block mb-2">Total a Pagar</span>
                        <div class="text-4xl font-black text-amber-600">
                            R$ {{ number_format($this->totalToPay(), 2, ',', '.') }}
                        </div>
                    </div>

                    <!-- Pix Section -->
                    <div class="bg-white dark:bg-stone-900/50 p-8 rounded-[2.5rem] border border-stone-100 dark:border-stone-800/50 shadow-inner">
                        <h3 class="font-bold mb-6 flex items-center justify-center gap-2">
                            <span class="text-xl">⚡</span> Pix Copia e Cola
                        </h3>
                        
                        <div x-data="{ copied: false }" class="space-y-4">
                            <div class="bg-stone-50 dark:bg-stone-950 p-4 rounded-2xl border border-stone-200 dark:border-stone-800 text-xs font-mono break-all text-stone-500 select-all overflow-hidden line-clamp-2">
                                {{ $this->pixCopiaECola }}
                            </div>
                            
                            <button 
                                @click="
                                    navigator.clipboard.writeText('{{ $this->pixCopiaECola }}');
                                    copied = true;
                                    setTimeout(() => copied = false, 2000);
                                "
                                class="w-full py-5 rounded-2xl bg-amber-500 hover:bg-amber-600 text-white font-black text-lg transition-all shadow-lg shadow-amber-500/20 active:scale-95 flex items-center justify-center gap-3"
                            >
                                <span x-show="!copied">📋 Copiar Código</span>
                                <span x-show="copied">✅ Copiado!</span>
                            </button>
                        </div>

                        <div class="mt-6 text-[10px] text-stone-400 font-bold uppercase tracking-widest">
                            Beneficiário: {{ $this->event->pix_name }}
                        </div>
                    </div>
                </section>

                <div class="text-center">
                    <p class="text-stone-400 text-xs italic">Dúvidas sobre o valor? Entre em contato com o anfitrião.</p>
                </div>
            </div>
        @endif
    </div>
</div>
