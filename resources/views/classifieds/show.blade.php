@php
$p=$ad->images->first()?->path;
$img=$p?asset("storage/".ltrim($p,"/")):asset("images/og-default.jpg");
$pr=$ad->price?"Rs ".number_format((float)$ad->price):"Call for Price";
$ct=$ad->city?->name??"Pakistan";
$d=\Illuminate\Support\Str::limit(strip_tags($ad->description??($pr." - ".$ct." | janaydey.com")),155);
@endphp
@push("meta")
<link rel="canonical" href="{{ url("/ads/".$ad->slug) }}">
<meta property="og:type" content="product">
<meta property="og:site_name" content="Janaydey.com">
<meta property="og:title" content="{{ $ad->title }} ({{ $pr }}) - {{ $ct }}">
<meta property="og:description" content="{{ $d }}">
<meta property="og:url" content="{{ url("/ads/".$ad->slug) }}">
<meta property="og:image" content="{{ $img }}">
<meta name="twitter:card" content="summary_large_image">
@endpush
@extends('layouts.app')
@section('title', $ad->title.' — janaydey.com')
@section('content')
@php
  $cat = $ad->category; $par = $cat?->parent;
  $rows = collect($ad->category_values ?? [])->filter()->all();
  $rows['Condition'] = ucfirst($ad->condition);
  if ($ad->area) $rows['Area'] = $ad->area->name;
@endphp
<nav class="mb-3 flex flex-wrap gap-1 text-sm text-slate-500">
  <a href="{{ route('home') }}">Home</a>
  @if($par)<span>/</span><a href="{{ route('category', $par->slug) }}">{{ $par->name }}</a>@endif
  @if($cat)<span>/</span><a href="{{ route('category', $cat->slug) }}">{{ $cat->name }}</a>@endif
  @if($ad->city)<span>/</span><span>{{ $ad->city->name }}</span>@endif
</nav>
<div style="display:flex;flex-wrap:wrap;gap:16px;align-items:flex-start">
  <div style="flex:2 1 420px;min-width:0" class="space-y-4">
@include('classifieds._gallery')
    <div class="rounded-xl border bg-white p-5">
      <div class="text-3xl font-extrabold text-emerald-700">@if($ad->is_featured)<span style="display:inline-block;background:#ffce32;color:#10231c;font-size:11px;font-weight:800;padding:2px 8px;border-radius:4px">&#9733; FEATURED</span><br>@endif{{ $ad->price ? 'Rs '.number_format($ad->price) : 'Call for Price' }}@if($ad->is_negotiable)<span class="ml-2 text-sm font-medium text-slate-500">(Negotiable)</span>@endif</div>
      <h1 class="mt-1 text-xl font-bold">{{ $ad->title }}</h1>
      <div class="mt-1 text-sm text-slate-500">{{ $ad->area?->name ? $ad->area->name.", " : "" }}{{ $ad->city?->name }} · {{ $ad->created_at->diffForHumans() }}</div>
    </div>
    <div class="rounded-xl border bg-white p-5">
      <h2 class="mb-3 text-lg font-bold">Details</h2>
      <div class="grid gap-x-8 gap-y-2 text-sm sm:grid-cols-2">
        @foreach($rows as $k => $v)<div class="flex justify-between border-b py-1.5"><span class="text-slate-500">{{ $k }}</span><span class="font-medium">{{ $v }}</span></div>@endforeach
      </div>
    </div>
    <div class="rounded-xl border bg-white p-5">
      <h2 class="mb-2 text-lg font-bold">Description</h2>
      <p class="whitespace-pre-line text-slate-700">{{ $ad->description }}</p>
    </div>
  </div>
  <div style='flex:1 1 280px;min-width:0'>@include('classifieds._seller')@include('classifieds._sameprice')</div>
</div>
@if($related->count())
<h2 class="mb-3 mt-8 text-lg font-bold">Milti julti ads</h2>
<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:12px">
  @foreach($related as $r)
  <a href="{{ route('ads.show', $r->slug) }}" class="overflow-hidden rounded-lg border bg-white">
    @if($im = $r->images->first()?->path)<img src="{{ asset('storage/'.$im) }}" alt="" class="h-36 w-full object-cover">@else<div class="h-36 bg-slate-100"></div>@endif
    <div class="p-3"><b>{{ $r->price ? 'Rs '.number_format($r->price) : 'Call for Price' }}</b><div class="truncate">{{ $r->title }}</div></div>
  </a>
  @endforeach
</div>
@endif
@include('partials.safety')
@endsection
{{-- END --}}



@push("meta")
<script type="application/ld+json">
{!! json_encode([
  '@@context' => 'https://schema.org',
  '@type' => 'Product',
  'name' => $ad->title,
  'description' => \Illuminate\Support\Str::limit(strip_tags($ad->description ?? $ad->title), 300),
  'url' => url('/ads/' . $ad->slug),
  'image' => $img,
  'offers' => [
    '@type' => 'Offer',
    'priceCurrency' => 'PKR',
    'price' => (float) ($ad->price ?? 0),
    'availability' => 'https://schema.org/InStock',
  ],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
</script>
@endpush
