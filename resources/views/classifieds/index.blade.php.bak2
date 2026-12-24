@extends('layouts.app')
@section('title', 'janaydey.com — Buy & Sell in Pakistan')
@section('content')
@php $home = \App\Support\Home::get(); @endphp
<style>.ad-grid{grid-template-columns:repeat({{ (int) $home['mobile'] }},minmax(0,1fr))!important}@media(min-width:1024px){.ad-grid{grid-template-columns:repeat({{ (int) $home['ads'] }},minmax(0,1fr))!important}}</style>
<style>.home-banner{height:{{ (int) $home['banner_h'] }}px}.cat-grid .w-14{width:{{ (int) $home['icon'] }}px;height:{{ (int) $home['icon'] }}px}.cat-grid .w-11{width:80%;height:80%}.ad-grid .h-44{height:{{ (int) $home['ad_h'] }}px}@media(min-width:640px) and (max-width:1023px){.ad-grid{grid-template-columns:repeat(2,minmax(0,1fr))!important}}@media(max-width:1023px){.home-sec{width:100%!important}}</style>
@php $side = collect($home['sections'])->firstWhere('key', 'categories')['show'] ?? true; @endphp
@include('partials.strip')
<div class="hero-brand-wrap" style="max-width:840px;margin:14px auto 22px;text-align:center;padding:24px;border-radius:26px;background:linear-gradient(135deg,rgba(6,78,59,0.96),rgba(15,118,110,0.90));border:1px solid rgba(251,191,36,0.48);box-shadow:0 22px 52px rgba(0,0,0,0.34)"><div style="display:inline-flex;align-items:center;gap:8px;padding:6px 16px;border-radius:999px;background:rgba(251,191,36,0.16);border:1px solid rgba(251,191,36,0.45);color:#fde68a;font-size:13px;font-weight:800;letter-spacing:0.14em;margin-bottom:14px"><span style="width:8px;height:8px;border-radius:50%;background:#34d399"></span>Janaydey.com</div><h1 class="hero-main" style="margin:0;display:flex;flex-wrap:wrap;justify-content:center;gap:12px;line-height:1.15"><span style="padding:11px 22px;border-radius:16px;background:linear-gradient(135deg,#047857,#10b981);color:#ecfdf5;font-size:clamp(20px,3vw,32px);font-weight:800">Buy Anything</span><span style="padding:11px 22px;border-radius:16px;background:linear-gradient(135deg,#b45309,#f59e0b);color:#fffbeb;font-size:clamp(20px,3vw,32px);font-weight:800">Sell Anything</span><span style="padding:11px 22px;border-radius:16px;background:linear-gradient(135deg,#0369a1,#38bdf8);color:#f0f9ff;font-size:clamp(20px,3vw,32px);font-weight:800">Discover</span></h1></div>
<style>.hero-main{text-align:center;font-weight:800;font-size:clamp(32px,6vw,60px);line-height:1.15;margin:8px 0 24px;color:color-mix(in srgb,var(--b) 70%,#00140e)}main form[method=GET]::before{display:none}</style>
<div class="home-wrap">
@if($side)@include('partials.home-side')@endif
<div class="home-main">
@foreach($home['sections'] as $sec)
@continue(! $sec['show'] || $sec['key'] === 'categories')
<div class="home-sec mx-auto" style="width:{{ (int)($sec['width'] ?? 100) }}%;margin-bottom:{{ (int)($sec['space'] ?? 0) }}px">
@if($sec['key'] === 'banner' && ($home['title'] || $home['banner']))
<div class="relative mb-6 overflow-hidden rounded-2xl bg-emerald-700" style="min-height:260px">
  @if($home['banner'])<img src="{{ asset('storage/'.$home['banner']) }}" alt="" class="home-banner block w-full object-cover">@else<div class="home-banner"></div>@endif
  @if($home['title'])<div class="absolute inset-0 flex items-center justify-center p-5 text-center" style="background:linear-gradient(135deg,rgba(4,120,87,.88),rgba(15,23,42,.8))"><h1 class="font-extrabold leading-tight text-white" style="font-size:clamp(1.9rem,5.5vw,3.8rem);text-shadow:0 3px 14px rgba(0,0,0,.4)">@foreach(explode('|', $home['title']) as $n => $t)<span class="block {{ $n === 1 ? 'text-amber-300' : '' }}">{{ trim($t) }}</span>@endforeach</h1></div>@endif
</div>
@elseif($sec['key'] === 'categories')
<div class="mb-6">@include('partials.olx-category-bar')</div>
@elseif($sec['key'] === 'search')
<form method="GET" class="mb-8 grid grid-cols-2 gap-2 rounded-2xl border-2 border-emerald-600 bg-white p-2 md:grid-cols-4">
  <input type="text" name="q" value="{{ request('q') }}" placeholder="Mobile, car, ghar talash karen" class="col-span-2 min-w-0 rounded-lg bg-slate-100 px-3 py-3 md:col-span-1">
  <select name="city" class="min-w-0 rounded-lg bg-slate-100 px-3 py-3">
    <option value="">All Cities</option>
    @foreach($cities as $c)
      <option value="{{ $c->slug }}" @selected(request('city') === $c->slug)>{{ $c->name }}</option>
    @endforeach
  </select>
  <select name="category" class="min-w-0 rounded-lg bg-slate-100 px-3 py-3 text-sm">
  <option value="">All Categories</option>
  @foreach($navCategories as $parent)
    <optgroup label="{{ $parent->name }}">
      <option value="{{ $parent->slug }}" @selected(request('category')==$parent->slug)>All in {{ $parent->name }}</option>
      @foreach($parent->children as $child)
        <option value="{{ $child->slug }}" @selected(request('category')==$child->slug)>{{ $child->name }}</option>
      @endforeach
    </optgroup>
  @endforeach
</select>
  <button class="col-span-2 rounded-lg bg-emerald-700 px-4 py-3 font-bold text-white md:col-span-1">Search</button>
</form>
@elseif($sec['key'] === 'ads')
<div class="mb-6">
@include('partials.sort')
<h2 class="mb-3 text-xl font-bold">Taza ads</h2>
<div class="ad-grid grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-4">
@forelse($ads as $ad)
  <a href="{{ route('ads.show', $ad->slug) }}" class="flex min-w-0 flex-col overflow-hidden rounded-xl border border-slate-200 bg-white hover:border-emerald-600 hover:shadow-lg">
    @php $img = $ad->images->first()?->path; @endphp
    <div class="h-44 bg-slate-100 flex items-center justify-center">
      @if($img)
        <img src="{{ asset('storage/' . $img) }}" alt="{{ $ad->title }}" class="w-full h-full object-cover">
      @else
        <span class="text-slate-400 text-sm">No Photo</span>
      @endif
    </div>
    <div class="flex flex-1 flex-col p-3">
      <div class="text-lg font-extrabold text-emerald-800">@if($ad->is_featured)<span style="display:inline-block;background:#ffce32;color:#10231c;font-size:11px;font-weight:800;padding:2px 8px;border-radius:4px">&#9733; FEATURED</span><br>@endif{{ $ad->price ? 'PKR ' . number_format($ad->price) : 'Call for Price' }}</div>
      <div class="line-clamp-2 text-sm">{{ $ad->title }}</div>
      <div class="mt-auto pt-2 text-xs text-slate-500">{{ collect([$ad->area?->name, $ad->city?->name])->filter()->implode(", ") }}<br>{{ $ad->created_at?->diffForHumans() }}</div>
    </div>
  </a>
@empty
  <p class="text-slate-500 col-span-full">Koi active ad nahi mila. Admin panel se pehla ad active karein.</p>
@endforelse
</div>

<div class="mt-6">{{ $ads->links() }}</div>
</div>
@endif
</div>
@endforeach
</div>
</div>
@endsection
