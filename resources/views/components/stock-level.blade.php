@props(['product'])
@php $lvl = $product->level(); $pct = min(100, $product->min_stock ? round($product->stock / ($product->min_stock * 3) * 100) : 100); @endphp
<div {{ $attributes->class(['flex items-center gap-2']) }}>
    <span class="h-1.5 w-16 overflow-hidden rounded-full bg-ink/10"><span @class(['block h-full', 'bg-ok' => $lvl === 'ok', 'bg-brand' => $lvl === 'low', 'bg-danger' => $lvl === 'empty']) style="width: {{ max(4, $pct) }}%"></span></span>
    <span @class(['font-mono text-xs', 'font-bold text-danger' => $lvl === 'empty', 'font-bold text-warn' => $lvl === 'low'])>{{ $product->stock }}</span>
</div>
