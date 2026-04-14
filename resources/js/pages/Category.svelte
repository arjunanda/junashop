<script lang="ts">
    import { i18n } from '@/lib/i18n.svelte';
    import MobileLayout from '@/layouts/MobileLayout.svelte';
    import Card from '@/components/Card.svelte';
    import ProductCard from '@/components/ProductCard.svelte';
    import Button from '@/components/Button.svelte';

    let { category = 'games' } = $props();
    let searchQuery = $state('');
    let activeGroup = $state('all');
    let isLoading = $state(false);

    const currentCategory = $derived(category.toLowerCase());

    const groups = $derived({
        games: [
            { id: 'all', label: i18n.t.all_units, icon: 'M4 6h16M4 12h16M4 18h16' },
            { id: 'topup', label: i18n.t.direct_reload, icon: 'M13 10V3L4 14h7v7l9-11h-7z' },
            { id: 'vouchers', label: i18n.t.voucher_keys, icon: 'M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z' },
        ],
        digital: [
            { id: 'all', label: i18n.t.all_assets, icon: 'M4 6h16M4 12h16M4 18h16' },
            { id: 'accounts', label: i18n.t.auth_accounts, icon: 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z' },
            { id: 'books', label: i18n.t.knowledge_docs, icon: 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253' },
            { id: 'subscription', label: i18n.t.access_pass, icon: 'M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z' },
        ]
    } as Record<string, {id: string, label: string, icon: string}[]>);

    const categoryData: Record<string, any[]> = {
        games: [
            { id: 1, name: 'Mobile Legends Diamond', category: 'topup', price: 15600, image: 'https://img.icons8.com/color/96/mobile-legends.png', isHot: true },
            { id: 4, name: 'Genshin Impact Genesis', category: 'topup', price: 145000, image: 'https://img.icons8.com/color/96/genshin-impact.png', isHot: true },
            { id: 5, name: 'Free Fire Diamonds', category: 'topup', price: 10000, image: 'https://img.icons8.com/color/96/free-fire.png', isHot: false },
            { id: 6, name: 'PUBG Mobile UC', category: 'topup', price: 20000, image: 'https://img.icons8.com/color/96/pubg.png', isHot: false },
            { id: 7, name: 'Google Play Voucher', category: 'vouchers', price: 65000, image: 'https://img.icons8.com/color/96/google-play.png', isHot: true },
        ],
        digital: [
            { id: 101, name: 'Netflix Premium 1 Month', category: 'accounts', price: 35000, image: 'https://img.icons8.com/color/96/netflix.png', isHot: true },
            { id: 102, name: 'Spotify Family 1 Month', category: 'accounts', price: 25000, image: 'https://img.icons8.com/color/96/spotify.png', isHot: false },
            { id: 103, name: 'Canva Pro Lifetime', category: 'subscription', price: 45000, image: 'https://img.icons8.com/color/96/canva.png', isHot: true },
            { id: 104, name: 'E-Book: Master Svelte 5', category: 'books', price: 75000, image: 'https://img.icons8.com/color/96/book.png', isHot: false },
            { id: 105, name: 'E-Book: Laravel API Pro', category: 'books', price: 125000, image: 'https://img.icons8.com/color/96/book.png', isHot: true },
            { id: 106, name: 'Youtube Premium 4 Months', category: 'accounts', price: 15000, image: 'https://img.icons8.com/color/96/youtube-play.png', isHot: false },
        ]
    };

    const currentGroups = $derived(groups[currentCategory] || []);
    const rawProducts = $derived(categoryData[currentCategory] || categoryData.games);

    const filteredProducts = $derived(
        rawProducts.filter(p => {
            const matchesSearch = p.name.toLowerCase().includes(searchQuery.toLowerCase());
            const matchesGroup = activeGroup === 'all' || p.category === activeGroup;
            return matchesSearch && matchesGroup;
        })
    );

    function toggleLoader() {
        isLoading = true;
        setTimeout(() => isLoading = false, 500);
    }

    function setGroup(id: string) {
        isLoading = true;
        activeGroup = id;
        setTimeout(() => isLoading = false, 400);
    }
</script>

<MobileLayout activeTab={currentCategory === 'games' || currentCategory === 'digital' ? currentCategory : 'home'}>
    <!-- Header -->
    <header class="px-8 pt-12 pb-8 bg-white border-b border-slate-100">
        <h1 class="text-xl font-black text-[#1E293B] uppercase tracking-[0.2em]">{currentCategory}</h1>
        <p class="text-[9px] text-slate-400 font-black uppercase tracking-widest mt-1">Authorized Distribution Point</p>
    </header>

    <!-- Search Bar -->
    <div class="px-8 mt-8 mb-6">
        <div class="relative group">
            <div class="absolute inset-y-0 left-4 flex items-center pointer-events-none text-slate-300">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
            </div>
            <input 
                type="text" 
                bind:value={searchQuery}
                placeholder={i18n.t.search_placeholder} 
                class="w-full bg-slate-50 border-2 border-slate-100 focus:border-[#1E293B] focus:bg-white rounded-sm py-4 pl-12 pr-4 text-[10px] font-black uppercase tracking-widest transition-all outline-none shadow-[2px_2px_0px_#F1F5F9]"
            />
        </div>
    </div>

    <!-- Quick Groupings Cards -->
    <div class="px-8 mb-10">
        <div class="flex gap-4 overflow-x-auto hide-scrollbar pb-4">
            {#each currentGroups as group}
                <button 
                    onclick={() => setGroup(group.id)}
                    class="flex-shrink-0"
                >
                    <Card padding="p-3" class="w-24 h-24 flex flex-col items-center justify-center text-center transition-all {activeGroup === group.id ? 'bg-[#1E293B] border-[#1E293B] text-white shadow-[4px_4px_0px_#D97706]' : 'bg-white border-slate-200 text-slate-500'}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d={group.icon} /></svg>
                        <span class="text-[8px] font-black uppercase tracking-tighter leading-tight">{group.label}</span>
                    </Card>
                </button>
            {/each}
        </div>
    </div>

    <div class="px-8 pb-16">
        {#if isLoading}
            <div class="grid grid-cols-2 gap-4">
                {#each Array(4) as _}
                    <div class="aspect-[3/4] bg-slate-50 border border-slate-200 animate-pulse"></div>
                {/each}
            </div>
        {:else if filteredProducts.length > 0}
            <div class="grid grid-cols-2 gap-4">
                {#each filteredProducts as product}
                    <ProductCard {product} />
                {/each}
            </div>
        {:else}
            <!-- Empty State -->
            <div class="py-20 flex flex-col items-center justify-center text-center px-10">
                <div class="w-32 h-32 bg-slate-50 border border-slate-200 flex items-center justify-center mb-8 shadow-[8px_8px_0px_#F1F5F9]">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-slate-200" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                </div>
                <h3 class="text-sm font-black text-[#1E293B] uppercase tracking-[0.2em] mb-4">{i18n.t.no_matching}</h3>
                <Button variant="outline" size="sm" class="px-8" onclick={toggleLoader}>{i18n.t.reset_filter}</Button>
            </div>
        {/if}
    </div>
</MobileLayout>

<style>
    .hide-scrollbar::-webkit-scrollbar {
        display: none;
    }
</style>
