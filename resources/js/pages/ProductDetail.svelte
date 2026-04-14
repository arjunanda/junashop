<script lang="ts">
    import { i18n } from '@/lib/i18n.svelte';
    import MobileLayout from '@/layouts/MobileLayout.svelte';
    import Card from '@/components/Card.svelte';
    import Button from '@/components/Button.svelte';
    import Badge from '@/components/Badge.svelte';

    let selectedDenom = $state(0);
    let userId = $state('');
    let serverId = $state('');

    const product = {
        name: 'Mobile Legends Diamond',
        category: 'Game Topup',
        image: 'https://img.icons8.com/color/96/mobile-legends.png',
        description: 'Instant diamond top up for Mobile Legends. Fast, cheap and reliable. Items will be added directly to your account.'
    };

    const denoms = [
        { id: 1, amount: '5 Diamonds', price: 1500 },
        { id: 2, amount: '12 Diamonds', price: 3500 },
        { id: 3, amount: '50 Diamonds', price: 15600, bestValue: true },
        { id: 4, amount: '150 Diamonds', price: 45000 },
        { id: 5, amount: '500 Diamonds', price: 145000 },
        { id: 6, amount: '1000 Diamonds', price: 285000 },
    ];
</script>

<MobileLayout activeTab="home">
    <!-- Header -->
    <header class="px-8 pt-12 pb-8 flex items-center justify-between bg-white border-b border-slate-100">
        <button onclick={() => window.history.back()} class="w-10 h-10 border border-slate-200 flex items-center justify-center text-[#1E293B] hover:bg-[#1E293B] hover:text-white transition-all shadow-sm">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
        </button>
        <button class="w-10 h-10 border border-slate-200 flex items-center justify-center text-slate-300 hover:text-rose-600 transition-all shadow-sm">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" /></svg>
        </button>
    </header>

    <!-- Product Info -->
    <div class="px-8 mt-10 mb-12">
        <div class="flex items-center gap-8">
            <div class="w-24 h-24 bg-slate-50 border border-slate-200 flex items-center justify-center p-4 shadow-[8px_8px_0px_#F1F5F9]">
                <img src={product.image} alt={product.name} class="w-full h-full object-contain" />
            </div>
            <div class="flex-1">
                <Badge status="info">{i18n.t.official_store}</Badge>
                <h1 class="text-xl font-black text-[#1E293B] uppercase tracking-tight mt-3">{product.name}</h1>
                <p class="text-[9px] text-amber-600 font-black uppercase tracking-[0.2em]">{product.category}</p>
            </div>
        </div>
    </div>

    <!-- User Input -->
    <div class="px-8 mb-10">
        <Card padding="p-8" class="border-[#1E293B]">
            <h3 class="text-[10px] font-black text-[#1E293B] uppercase tracking-[0.2em] mb-6 flex items-center gap-3">
                <span class="w-6 h-6 bg-[#1E293B] text-white flex items-center justify-center text-[9px]">01</span>
                {i18n.t.account_details}
            </h3>
            <div class="grid grid-cols-2 gap-6">
                <div class="flex flex-col gap-3">
                    <label class="text-[9px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1">{i18n.t.user_id_label}</label>
                    <input 
                        type="number" 
                        bind:value={userId}
                        placeholder="12345678" 
                        class="bg-slate-50 border-2 border-slate-100 focus:border-[#1E293B] focus:bg-white rounded-sm py-4 px-4 text-xs font-black transition-all outline-none"
                    />
                </div>
                <div class="flex flex-col gap-3">
                    <label class="text-[9px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1">{i18n.t.zone_id_label}</label>
                    <input 
                        type="number" 
                        bind:value={serverId}
                        placeholder="(1234)" 
                        class="bg-slate-50 border-2 border-slate-100 focus:border-[#1E293B] focus:bg-white rounded-sm py-4 px-4 text-xs font-black transition-all outline-none"
                    />
                </div>
            </div>
            <p class="text-[9px] text-slate-400 mt-6 font-black uppercase tracking-widest leading-loose">
                {i18n.t.id_find_help}
            </p>
        </Card>
    </div>

    <!-- Denominations -->
    <div class="px-8 mb-24">
        <h3 class="text-[10px] font-black text-[#1E293B] uppercase tracking-[0.2em] mb-6 flex items-center gap-3">
            <span class="w-6 h-6 bg-[#1E293B] text-white flex items-center justify-center text-[9px]">02</span>
            {i18n.t.select_amount}
        </h3>
        <div class="grid grid-cols-2 gap-4">
            {#each denoms as denom}
                <button 
                    onclick={() => selectedDenom = denom.id}
                    class="text-left relative"
                >
                    <Card 
                        padding="p-6" 
                        class="transition-all {selectedDenom === denom.id ? 'border-[#1E293B] bg-[#1E293B] text-white shadow-[4px_4px_0px_#D97706]' : 'bg-white border-slate-200 text-[#1E293B]'}"
                    >
                        <p class="text-[10px] font-black uppercase tracking-widest {selectedDenom === denom.id ? 'text-amber-500' : 'text-slate-500'}">{denom.amount}</p>
                        <p class="text-xs font-black mt-1">IDR {denom.price.toLocaleString()}</p>
                    </Card>
                </button>
            {/each}
        </div>
    </div>

    <!-- Bottom Action -->
    <div class="fixed bottom-0 w-full max-w-[500px] bg-white border-t-2 border-[#1E293B] px-8 py-6 flex items-center justify-between z-50">
        <div class="flex-1">
            <p class="text-[9px] font-black text-slate-400 uppercase tracking-[0.3em] mb-1">{i18n.t.total_payment}</p>
            <p class="text-xl font-black text-[#1E293B] tracking-widest">
                {selectedDenom ? `IDR ${denoms.find(d => d.id === selectedDenom)?.price.toLocaleString()}` : '---'}
            </p>
        </div>
        <Button size="lg" variant="primary" class="px-12" disabled={!selectedDenom || !userId}>
            {i18n.t.buy_now}
        </Button>
    </div>
</MobileLayout>
