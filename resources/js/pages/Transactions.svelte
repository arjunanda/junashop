<script lang="ts">
    import { i18n } from '@/lib/i18n.svelte';
    import MobileLayout from '@/layouts/MobileLayout.svelte';
    import Card from '@/components/Card.svelte';
    import Badge from '@/components/Badge.svelte';

    const transactions = [
        { id: 'TXN-772183', name: 'Mobile Legends 50D', date: 'APR 12, 2024 • 14:20', price: 15600, status: 'success', image: 'https://img.icons8.com/color/96/mobile-legends.png' },
        { id: 'TXN-772154', name: 'Genshin Impact 60XC', date: 'APR 11, 2024 • 09:15', price: 145000, status: 'pending', image: 'https://img.icons8.com/color/96/genshin-impact.png' },
        { id: 'TXN-771902', name: 'Telkomsel 10GB Data', date: 'APR 10, 2024 • 21:05', price: 92000, status: 'success', image: 'https://img.icons8.com/color/96/telkomsel.png' },
        { id: 'TXN-770831', name: 'PLN 50.000 Token', date: 'APR 08, 2024 • 18:45', price: 51500, status: 'failed', image: 'https://img.icons8.com/color/96/light.png' },
    ];
</script>

<MobileLayout activeTab="transactions">
    <header class="px-8 pt-12 pb-8 border-b border-slate-100 bg-white">
        <h1 class="text-xl font-black text-[#1E293B] uppercase tracking-[0.2em]">{i18n.t.order_history}</h1>
        <p class="text-[10px] text-slate-400 font-black uppercase tracking-widest mt-1">{i18n.t.audit_trail}</p>
    </header>

    <div class="px-8 mt-8 mb-8">
        <div class="flex gap-3 overflow-x-auto hide-scrollbar">
            <button class="bg-[#1E293B] text-white text-[9px] font-black uppercase tracking-[0.2em] px-6 py-2 border border-[#1E293B] whitespace-nowrap">VIEW_ALL</button>
            <button class="bg-white text-slate-400 text-[9px] font-black uppercase tracking-[0.2em] px-6 py-2 border border-slate-200 whitespace-nowrap">SUCCESSFUL</button>
            <button class="bg-white text-slate-400 text-[9px] font-black uppercase tracking-[0.2em] px-6 py-2 border border-slate-200 whitespace-nowrap">PENDING</button>
        </div>
    </div>

    <div class="px-8 pb-16">
        <div class="flex flex-col gap-6">
            {#each transactions as txn}
                <Card padding="p-2" hover={true} class="border-slate-200">
                    <div class="flex items-center gap-5 p-2">
                        <div class="w-14 h-14 bg-slate-50 border border-slate-100 p-3 flex-shrink-0">
                            <img src={txn.image} alt={txn.name} class="w-full h-full object-contain mix-blend-multiply" />
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex justify-between items-start mb-2">
                                <h3 class="text-xs font-black text-slate-800 uppercase truncate pr-2">{txn.name}</h3>
                                <Badge status={txn.status as any}>{txn.status}</Badge>
                            </div>
                            <div class="flex justify-between items-end">
                                <div>
                                    <p class="text-[9px] text-[#1E293B] font-black tracking-widest">{txn.id}</p>
                                    <p class="text-[8px] text-slate-400 font-bold uppercase mt-0.5">{txn.date}</p>
                                </div>
                                <div class="flex flex-col items-end">
                                    <span class="text-xs font-black text-[#1E293B] tracking-tight">IDR {txn.price.toLocaleString()}</span>
                                    <div class="flex items-center gap-1 mt-1">
                                        <span class="text-[8px] font-black text-amber-600 uppercase tracking-tighter">+{Math.floor(txn.price / 1000)} COINS</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </Card>
            {/each}
        </div>
    </div>
</MobileLayout>

<style>
    .hide-scrollbar::-webkit-scrollbar {
        display: none;
    }
</style>
