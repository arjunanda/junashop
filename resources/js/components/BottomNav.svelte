<script lang="ts">
    import { Link } from '@inertiajs/svelte';
    import { i18n } from '@/lib/i18n.svelte';

    let { activeTab = 'home' } = $props();

    const menu = $derived([
        { id: 'home', label: i18n.t.home, path: '/', icon: 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6' },
        { id: 'games', label: i18n.t.games, path: '/category/games', icon: 'M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-1a2 2 0 100 4h1a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-1a2 2 0 10-4 0v1a1 1 0 01-1 1H7a1 1 0 01-1-1v-3a1 1 0 011-1h1a2 2 0 100-4H7a1 1 0 01-1-1V7a1 1 0 011-1h3a1 1 0 001-1V4z' },
        { id: 'digital', label: i18n.t.digital, path: '/category/digital', icon: 'M12 11c0 3.517-1.009 6.799-2.753 9.571m-1.14-11.914c1.49-4.366 4.832-7.657 9.143-8.646m-11.14 11.914a10.023 10.023 0 01-4.753 5.429m14.286-13.571M21 12a9 9 0 11-18 0 9 9 0 0118 0z' },
        { id: 'transactions', label: 'History', path: '/transactions', icon: 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z' },
        { id: 'profile', label: 'Profile', path: '/profile', icon: 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z' }
    ]);
</script>

<nav class="fixed bottom-0 w-full max-w-[500px] bg-[#1E293B] border-t border-slate-700/50 px-2 py-4 flex justify-between items-center z-50 rounded-t-3xl shadow-[0_-10px_30px_rgba(0,0,0,0.2)]">
    {#each menu as m}
        <Link 
            href={m.path}
            class="flex flex-col items-center gap-1.5 flex-1 transition-all duration-300 {activeTab === m.id ? 'text-amber-400 scale-110' : 'text-slate-400 opacity-60 hover:opacity-100 hover:text-white'}"
        >
            <div class="relative">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 transition-transform duration-300 {activeTab === m.id ? 'drop-shadow-[0_0_8px_rgba(251,191,36,0.5)]' : ''}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d={m.icon} />
                </svg>
            </div>
            <span class="text-[9px] font-black uppercase tracking-widest text-center">{m.label}</span>
        </Link>
    {/each}
</nav>

<style>
    nav {
        background: linear-gradient(to bottom, #1E293B, #0F172A);
    }
</style>
