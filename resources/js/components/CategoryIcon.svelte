<script lang="ts">
    import { Link } from '@inertiajs/svelte';

    let { 
        icon, 
        label, 
        color = 'bg-slate-50', 
        textColor = 'text-slate-800',
        href = '#'
    } = $props();
</script>

<Link {href} class="flex flex-col items-center gap-3 group">
    <div class="w-14 h-14 border border-slate-200 bg-white flex items-center justify-center transition-all duration-300 group-hover:bg-[#1E293B] group-hover:text-white group-hover:shadow-[4px_4px_0px_#D97706] group-active:translate-y-0.5">
        <div class="transition-colors {textColor} group-hover:text-white">
            {@html icon}
        </div>
    </div>
    <span class="text-[9px] font-black text-slate-500 uppercase tracking-widest group-hover:text-[#1E293B] transition-colors text-center px-1">
        {label}
    </span>
</Link>

<style>
    div {
        border-radius: 2px;
    }
</style>
