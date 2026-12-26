@php $h = $ad->category?->parent?->name ?? $ad->category?->name; $p = $loop->index ? $g[$loop->index - 1]->category : null; @endphp
@if($h !== ($p?->parent?->name ?? $p?->name))
<h2 style="grid-column:1/-1" class="text-xl font-bold">{{ $h }}</h2>
@endif
