<script lang="ts">
    import type { Snippet } from 'svelte';
    import BottomNav from '@/components/BottomNav.svelte';

    let { children, activeTab = 'home' }: { children: Snippet, activeTab?: string } = $props();
</script>

<div class="min-h-screen bg-slate-50 flex justify-center">
    <div class="w-full max-w-[500px] bg-white min-h-screen relative flex flex-col shadow-xl">
        <main class="flex-1 pb-24">
            {@render children()}
        </main>
        
        <BottomNav {activeTab} />
    </div>
</div>

<style>
    /* Custom scrollbar for better mobile feel if viewed on desktop */
    :global(body) {
        background-color: #f1f5f9;
        font-family: 'Inter', system-ui, -apple-system, sans-serif;
    }
</style>
