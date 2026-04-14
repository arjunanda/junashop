<script lang="ts">
    import type { Snippet } from 'svelte';

    let { 
        status = 'success', 
        children 
    }: { 
        status?: 'success' | 'pending' | 'failed' | 'info',
        children: Snippet 
    } = $props();

    const styles = {
        success: 'bg-slate-50 text-emerald-700 border-emerald-200',
        pending: 'bg-slate-50 text-amber-700 border-amber-200',
        failed: 'bg-slate-50 text-rose-800 border-rose-200',
        info: 'bg-slate-50 text-slate-800 border-slate-300'
    };
</script>

<span class="inline-flex items-center px-4 py-1.5 rounded-sm text-[9px] font-black tracking-[0.2em] border-l-4 {styles[status]} uppercase transition-all duration-300">
    {@render children()}
</span>
