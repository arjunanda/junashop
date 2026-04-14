<script lang="ts">
    import { Link } from '@inertiajs/svelte';
    import { i18n } from '@/lib/i18n.svelte';
    import MobileLayout from '@/layouts/MobileLayout.svelte';
    import Card from '@/components/Card.svelte';
    import CategoryIcon from '@/components/CategoryIcon.svelte';
    import ProductCard from '@/components/ProductCard.svelte';
    import Button from '@/components/Button.svelte';

    const categories = [
        { label: 'Credit', href: '/category/credit', color: 'bg-slate-50', textColor: 'text-slate-800', icon: '<svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" /></svg>' },
        { label: 'Games', href: '/category/games', color: 'bg-slate-50', textColor: 'text-slate-800', icon: '<svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-1a2 2 0 100 4h1a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-1a2 2 0 10-4 0v1a1 1 0 01-1 1H7a1 1 0 01-1-1v-3a1 1 0 011-1h1a2 2 0 100-4H7a1 1 0 01-1-1V7a1 1 0 011-1h3a1 1 0 001-1V4z" /></svg>' },
        { label: 'Electricity', href: '/category/electricity', color: 'bg-slate-50', textColor: 'text-slate-800', icon: '<svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>' },
        { label: 'Digital', href: '/category/digital', color: 'bg-slate-50', textColor: 'text-slate-800', icon: '<svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" /></svg>' },
        { label: 'Vouchers', href: '/category/vouchers', color: 'bg-slate-50', textColor: 'text-slate-800', icon: '<svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" /></svg>' },
        { label: 'Streaming', href: '/category/streaming', color: 'bg-slate-50', textColor: 'text-slate-800', icon: '<svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 4v16M17 4v16M3 8h4m10 0h4M3 12h18M3 16h4m10 0h4M4 20h16a1 1 0 001-1V5a1 1 0 00-1-1H4a1 1 0 00-1 1v14a1 1 0 001 1z" /></svg>' },
        { label: 'Data', href: '/category/data', color: 'bg-slate-50', textColor: 'text-slate-800', icon: '<svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0M1.394 9.393c5.857-5.857 15.355-5.857 21.213 0" /></svg>' },
        { label: 'Settings', href: '/profile', color: 'bg-slate-50', textColor: 'text-slate-800', icon: '<svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" /></svg>' },
    ];

    const featuredProducts = [
        { id: 1, name: 'Mobile Legends 50D', category: 'OFFICIAL RELOAD', price: 15600, image: 'https://img.icons8.com/color/96/mobile-legends.png', isHot: true },
        { id: 2, name: 'Telkomsel 10GB / 30D', category: 'LOCAL DATA', price: 92000, image: 'https://img.icons8.com/color/96/telkomsel.png', isHot: false },
        { id: 4, name: 'Genesis Crystal 60', category: 'GENSHIN TOPUP', price: 145000, image: 'https://img.icons8.com/color/96/genshin-impact.png', isHot: true },
    ];
</script>

<MobileLayout activeTab="home">
    <!-- Header -->
    <header class="px-8 pt-12 pb-8 flex items-center justify-between bg-white border-b border-slate-100">
        <div>
            <h1 class="text-xl font-black text-[#1E293B] uppercase tracking-[0.2em]">JUNASHOP <span class="text-amber-500">.</span></h1>
            <p class="text-[10px] text-slate-400 font-black uppercase tracking-widest mt-1">{i18n.t.welcome} Arjuanda!</p>
        </div>
        <div class="flex gap-2">
            <div class="flex flex-col items-end">
                <div class="flex items-center gap-1 bg-amber-50 px-2 py-1 border border-amber-100">
                    <span class="text-[10px] font-black text-amber-600 tracking-tighter decoration-slate-950">{i18n.t.coins}</span>
                    <span class="text-xs font-black text-amber-700">1.250</span>
                </div>
            </div>
        </div>
    </header>

    <!-- Juna Coins Status Card -->
    <div class="px-8 mt-10 mb-10">
        <div class="relative">
            <Card padding="p-0" class="overflow-hidden border-2 border-[#1E293B] shadow-[8px_8px_0px_#1E293B]">
                <div class="p-8 bg-white">
                    <div class="flex justify-between items-start mb-4">
                        <span class="text-[9px] font-black text-slate-400 uppercase tracking-[0.3em]">{i18n.t.coins}</span>
                        <div class="flex items-center gap-1">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            <span class="text-[8px] font-black text-[#1E293B] uppercase tracking-widest">{i18n.t.secure}</span>
                        </div>
                    </div>
                    <div class="flex flex-col">
                        <span class="text-[10px] font-black text-slate-400 mb-1 uppercase tracking-widest">LOYALTY RESERVE</span>
                        <span class="text-3xl font-black text-[#1E293B] tracking-widest">1.250 <span class="text-xs text-amber-500 uppercase">COINS</span></span>
                    </div>
                </div>
                <div class="grid grid-cols-1 border-t border-[#1E293B]">
                    <button class="py-4 text-[10px] font-black text-[#1E293B] bg-amber-400 uppercase tracking-[0.2em] hover:bg-amber-500 transition-colors uppercase font-black">
                        {i18n.t.withdraw} / REDEEM ASSETS
                    </button>
                </div>
            </Card>
        </div>
    </div>

    <!-- Popular Products Slider -->
    <section class="mb-12">
        <div class="px-8 flex flex-col mb-6">
            <h2 class="text-sm font-black text-[#1E293B] uppercase tracking-[0.3em] mb-1">{i18n.t.popular}</h2>
            <div class="h-1 w-12 bg-amber-500"></div>
        </div>
        
        <div class="flex px-8 overflow-x-auto gap-4 snap-x hide-scrollbar pb-4">
            {#each featuredProducts as product}
                <div class="min-w-[200px] snap-center">
                    <Link href="/product/{product.id}">
                        <Card padding="p-4" hover={true} class="bg-white border-slate-200 h-full flex flex-col justify-between">
                            <div class="w-full aspect-square bg-slate-50 border border-slate-100 p-4 mb-4 flex items-center justify-center">
                                <img src={product.image} alt={product.name} class="w-full h-full object-contain" />
                            </div>
                            <div>
                                <h3 class="text-xs font-black text-slate-800 uppercase tracking-tight line-clamp-1">{product.name}</h3>
                                <p class="text-[10px] font-black text-amber-600 uppercase mt-1 tracking-widest">IDR {product.price.toLocaleString()}</p>
                            </div>
                            <Button size="sm" variant="primary" class="mt-4 w-full py-2">{i18n.t.get_now}</Button>
                        </Card>
                    </Link>
                </div>
            {/each}
        </div>
    </section>

    <!-- Classic Promo -->
    <div class="px-8 mb-12">
        <div class="bg-amber-50 border-l-8 border-amber-500 p-6">
            <div class="flex justify-between items-center mb-2">
                <span class="text-[10px] font-black text-amber-700 uppercase tracking-widest">{i18n.t.promo}</span>
                <span class="text-[10px] font-black text-amber-900">BOOST REWARD</span>
            </div>
            <h4 class="text-sm font-black text-[#1E293B] leading-tight uppercase tracking-tight mb-4">Complete your next transaction to earn +100 Juna Coins.</h4>
            <Button variant="outline" size="sm" class="bg-white border-amber-500 text-amber-700 uppercase">CLAIM REWARD</Button>
        </div>
    </div>

    <!-- Services Section -->
    <section class="px-8 mb-12">
        <div class="flex flex-col mb-8">
            <h2 class="text-sm font-black text-[#1E293B] uppercase tracking-[0.3em] mb-1">{i18n.t.services}</h2>
            <div class="h-1 w-12 bg-amber-500"></div>
        </div>
        <div class="grid grid-cols-4 gap-y-10">
            {#each categories as cat}
                <CategoryIcon {...cat} />
            {/each}
        </div>
    </section>
</MobileLayout>
