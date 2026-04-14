<script lang="ts">
    import type { Snippet } from 'svelte';

    let { 
        children, 
        class: className = '',
        padding = 'p-6',
        hover = false
    }: { 
        children: Snippet, 
        class?: string,
        padding?: string,
        hover?: boolean
    } = $props();
</script>

<div class="{className.includes('bg-') ? '' : 'bg-white'} border border-slate-200/60 shadow-[4px_4px_0px_rgba(30,41,59,0.05)] overflow-hidden transition-all duration-300 {hover ? 'hover:shadow-[8px_8px_0px_rgba(30,41,59,0.1)] hover:-translate-x-0.5 hover:-translate-y-0.5' : ''} {padding} {className}">
    {@render children()}
</div>

<style>
    /* Classic touch: sharp box shadows instead of soft blurs */
    div {
        border-radius: 4px; /* Minimal rounding for 'Classic Modern' */
    }
</style>
