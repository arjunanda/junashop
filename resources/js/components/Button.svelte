<script lang="ts">
    import type { Snippet } from 'svelte';

    let { 
        variant = 'primary', 
        size = 'md', 
        children, 
        class: className = '',
        ...props 
    }: { 
        variant?: 'primary' | 'secondary' | 'outline' | 'ghost' | 'danger',
        size?: 'sm' | 'md' | 'lg' | 'full',
        children: Snippet,
        class?: string,
        [key: string]: any
    } = $props();

    const variants = {
        primary: 'bg-[#1E293B] text-white hover:bg-slate-800 shadow-lg shadow-slate-200 active:translate-y-0.5',
        secondary: 'bg-[#D97706] text-white hover:bg-amber-700 shadow-lg shadow-amber-100 active:translate-y-0.5',
        outline: 'border-2 border-[#1E293B] text-[#1E293B] hover:bg-slate-50 active:translate-y-0.5',
        ghost: 'text-slate-500 hover:bg-slate-100',
        danger: 'bg-rose-900 text-white hover:bg-rose-950 shadow-lg'
    };

    const sizes = {
        sm: 'px-4 py-2 text-[10px] font-bold uppercase tracking-[0.1em] rounded-md',
        md: 'px-6 py-3 text-xs font-black uppercase tracking-[0.1em] rounded-lg',
        lg: 'px-10 py-4 text-sm font-black uppercase tracking-[0.15em] rounded-xl',
        full: 'w-full py-5 text-sm font-black uppercase tracking-[0.15em] rounded-xl'
    };
</script>

<button 
    class="inline-flex items-center justify-center transition-all duration-300 disabled:opacity-50 disabled:pointer-events-none {variants[variant]} {sizes[size]} {className}"
    {...props}
>
    {@render children()}
</button>
