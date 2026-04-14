<script lang="ts">
    import { Link } from '@inertiajs/svelte';
    import Card from './Card.svelte';
    import Badge from './Badge.svelte';

    let { product } = $props();
</script>

<Link href="/product/{product.id}">
    <Card padding="p-4" hover={true} class="relative bg-white border-slate-200 h-full flex flex-col">
        {#if product.isHot}
            <div class="absolute -top-1 -right-1 z-10 rotate-12">
                <span class="text-[8px] bg-rose-600 text-white px-3 py-1 font-black uppercase tracking-tighter shadow-md">HOT</span>
            </div>
        {/if}
        
        <div class="w-full aspect-square bg-slate-50 border border-slate-100 flex items-center justify-center p-6 mb-5">
            <img src={product.image} alt={product.name} class="w-full h-full object-contain mix-blend-multiply" />
        </div>

        <div class="flex-1 flex flex-col">
            <span class="text-[8px] font-black text-amber-600 uppercase tracking-[0.2em] mb-1">{product.category}</span>
            <h3 class="text-[11px] font-black text-[#1E293B] uppercase tracking-tight line-clamp-2 leading-snug mb-3 pr-2">
                {product.name}
            </h3>
            
            <div class="mt-auto">
                <div class="text-[11px] font-black text-[#1E293B] tracking-widest bg-slate-50 border border-slate-100 px-3 py-2 text-center">
                    IDR {product.price.toLocaleString()}
                </div>
            </div>
        </div>
    </Card>
</Link>
