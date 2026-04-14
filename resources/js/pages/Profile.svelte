<script lang="ts">
    import { i18n } from '@/lib/i18n.svelte';
    import MobileLayout from '@/layouts/MobileLayout.svelte';
    import Card from '@/components/Card.svelte';
    import Button from '@/components/Button.svelte';
    import Badge from '@/components/Badge.svelte';

    const user = {
        name: 'ARJUANDA HENDAR',
        email: 'HENDAR@ARJUNANDA.COM',
        id: 'AUTH-199402',
        joined: 'APR 2024',
        balance: 2450000,
        coins: 1250,
        level: 'MASTER_LEVEL'
    };

    const menuItems = [
        { label: 'Security Protocols', icon: 'M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z' },
        { label: 'Payment Channels', icon: 'M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z' },
        { label: 'System Preferences', icon: 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37a1.724 1.724 0 002.572-1.065z' },
    ];
</script>

<MobileLayout activeTab="profile">
    <div class="px-8 pt-16 text-center pb-12 bg-white">
        <div class="relative inline-block mb-6">
            <div class="w-32 h-32 bg-slate-50 border-2 border-[#1E293B] flex items-center justify-center p-1 shadow-[8px_8px_0px_#1E293B]">
                <img src="https://api.dicebear.com/7.x/shapes/svg?seed=Classic" alt="Avatar" class="w-full h-full bg-white opacity-80" />
            </div>
        </div>
        <h2 class="text-xl font-black text-[#1E293B] uppercase tracking-[0.2em]">{user.name}</h2>
        <div class="flex items-center justify-center gap-3 mt-3">
            <Badge status="info">{user.level}</Badge>
            <span class="text-[9px] font-black text-slate-400 uppercase tracking-widest">ID {user.id}</span>
        </div>
    </div>

    <!-- Stats Matrix -->
    <div class="px-8 grid grid-cols-2 gap-4 mb-10">
        <Card padding="p-6" class="bg-[#1E293B] border-[#0F172A] shadow-[4px_4px_0px_#D97706] text-white">
            <p class="text-[8px] font-black text-amber-500 uppercase tracking-[0.2em] mb-1">{i18n.t.balance}</p>
            <p class="text-xs font-black tracking-tighter truncate">IDR {user.balance.toLocaleString()}</p>
        </Card>
        <Card padding="p-6" class="bg-amber-400 border-amber-500 shadow-[4px_4px_0px_#1E293B] text-[#1E293B]">
            <p class="text-[8px] font-black text-[#1E293B] opacity-60 uppercase tracking-[0.2em] mb-1">{i18n.t.coins}</p>
            <p class="text-xs font-black tracking-tighter truncate">{user.coins.toLocaleString()} C</p>
        </Card>
    </div>

    <!-- Language Selector -->
    <div class="px-8 mb-10">
        <h3 class="text-[10px] font-black text-slate-400 uppercase tracking-[0.3em] mb-4 ml-1">{i18n.t.lang_settings}</h3>
        <div class="grid grid-cols-2 gap-2">
            <button 
                onclick={() => i18n.setLang('id')}
                class="py-3 text-[10px] font-black border-2 transition-all {i18n.lang === 'id' ? 'bg-[#1E293B] text-white border-[#1E293B]' : 'bg-white text-slate-400 border-slate-100 hover:border-slate-300'}"
            >
                INDONESIA (ID)
            </button>
            <button 
                onclick={() => i18n.setLang('en')}
                class="py-3 text-[10px] font-black border-2 transition-all {i18n.lang === 'en' ? 'bg-[#1E293B] text-white border-[#1E293B]' : 'bg-white text-slate-400 border-slate-100 hover:border-slate-300'}"
            >
                ENGLISH (EN)
            </button>
        </div>
    </div>

    <div class="px-8 pb-20">
        <h3 class="text-[10px] font-black text-slate-400 uppercase tracking-[0.3em] mb-6">SYSTEM ACCESS</h3>
        <div class="flex flex-col gap-4">
            {#each menuItems as item}
                <button class="text-left w-full group">
                    <Card padding="p-4" class="flex items-center justify-between border-slate-200 group-hover:bg-slate-50 transition-all">
                        <div class="flex items-center gap-5">
                            <div class="w-10 h-10 border border-slate-200 bg-white flex items-center justify-center text-slate-800 transition-all group-hover:bg-[#1E293B] group-hover:text-white">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d={item.icon} /></svg>
                            </div>
                            <span class="text-xs font-black text-slate-700 uppercase tracking-wide">{item.label}</span>
                        </div>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-slate-300 group-hover:text-[#1E293B] group-hover:translate-x-1 transition-all" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7" /></svg>
                    </Card>
                </button>
            {/each}
            
            <button class="mt-8">
                <Button variant="outline" size="full" class="bg-rose-50 text-rose-800 border-rose-200 shadow-none uppercase">{i18n.t.logout}</Button>
            </button>
        </div>
    </div>
</MobileLayout>
