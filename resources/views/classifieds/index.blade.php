@extends('layouts.app')
@section('title', 'janaydey.com — Buy & Sell in Pakistan')
@section('content')
@if(! request()->hasAny(['q', 'city', 'category', 'page', 'sort']))
@include('classifieds._olxhome')
@else
<div class="jd-top-search-wrap" style="max-width:1120px;margin:14px auto 12px;padding:0 12px"><form method="GET" action="{{ url('/') }}" style="display:flex;flex-wrap:wrap;gap:10px;align-items:center;padding:12px;border-radius:20px;background:#ffffff;border:2px solid #0f766e;box-shadow:0 14px 34px rgba(15,23,42,0.12)"><input type="text" name="q" value="{{ request('q') }}" placeholder="Mobile, car, ghar talash karen" style="flex:2 1 260px;min-height:50px;padding:0 16px;border-radius:14px;border:1px solid #cbd5e1;font-size:15px;font-weight:600;color:#0f172a;outline:none"><select name="city" style="flex:1 1 170px;min-height:50px;padding:0 14px;border-radius:14px;border:1px solid #cbd5e1;font-size:14px;font-weight:600;color:#0f172a;background:#f8fafc"><option value="">All Cities</option>@foreach($cities as $c)<option value="{{ $c->slug }}" @selected(request('city') === $c->slug)>{{ $c->name }}</option>@endforeach</select><select name="category" style="flex:1 1 170px;min-height:50px;padding:0 14px;border-radius:14px;border:1px solid #cbd5e1;font-size:14px;font-weight:600;color:#0f172a;background:#f8fafc"><option value="">All Categories</option>@foreach($navCategories as $parent)<optgroup label="{{ $parent->name }}"><option value="{{ $parent->slug }}" @selected(request('category')==$parent->slug)>All in {{ $parent->name }}</option>@foreach($parent->children as $child)<option value="{{ $child->slug }}" @selected(request('category')==$child->slug)>{{ $child->name }}</option>@endforeach</optgroup>@endforeach</select><button type="submit" style="min-height:50px;padding:0 26px;border-radius:14px;border:0;cursor:pointer;font-size:15px;font-weight:800;color:#ffffff;background:linear-gradient(135deg,#047857,#0f766e);box-shadow:0 8px 20px rgba(4,120,87,0.28)">Search</button></form></div>
@php $home = \App\Support\Home::get(); @endphp
<style>.ad-grid{grid-template-columns:repeat({{ (int) $home['mobile'] }},minmax(0,1fr))!important}@media(min-width:1024px){.ad-grid{grid-template-columns:repeat({{ (int) $home['ads'] }},minmax(0,1fr))!important}}</style>
<style>.home-banner{height:{{ (int) $home['banner_h'] }}px}.cat-grid .w-14{width:{{ (int) $home['icon'] }}px;height:{{ (int) $home['icon'] }}px}.cat-grid .w-11{width:80%;height:80%}.ad-grid .h-44{height:{{ (int) $home['ad_h'] }}px}@media(min-width:640px) and (max-width:1023px){.ad-grid{grid-template-columns:repeat(2,minmax(0,1fr))!important}}@media(max-width:1023px){.home-sec{width:100%!important}}</style>
@php $side = collect($home['sections'])->firstWhere('key', 'categories')['show'] ?? true; @endphp

<div class="hero-brand-wrap" style="max-width:920px;margin:18px auto 24px;text-align:center;padding:8px 12px;background:transparent;border:0;box-shadow:none"><div style="font-size:clamp(26px,3.8vw,42px);font-weight:900;letter-spacing:0.06em;color:#0f172a;margin-bottom:14px">Janaydey.com</div><h1 class="hero-main" style="margin:0;display:flex;flex-wrap:wrap;justify-content:center;gap:12px;line-height:1.15"><span style="padding:10px 22px;border-radius:16px;background:linear-gradient(135deg,#047857,#10b981);color:#ecfdf5;font-size:clamp(19px,2.8vw,30px);font-weight:800">Buy Anything</span><span style="padding:10px 22px;border-radius:16px;background:linear-gradient(135deg,#b45309,#f59e0b);color:#fffbeb;font-size:clamp(19px,2.8vw,30px);font-weight:800">Sell Anything</span><span style="padding:10px 22px;border-radius:16px;background:linear-gradient(135deg,#0369a1,#38bdf8);color:#f0f9ff;font-size:clamp(19px,2.8vw,30px);font-weight:800">Discover</span></h1></div>
<style>.hero-main{text-align:center;font-weight:800;font-size:clamp(32px,6vw,60px);line-height:1.15;margin:8px 0 24px;color:color-mix(in srgb,var(--b) 70%,#00140e)}main form[method=GET]::before{display:none!important}main form[method=GET]{background:#ffffff!important}</style>
<div class="home-wrap">
@if($side)@include('partials.home-side')@endif
<div class="home-main">
@foreach($home['sections'] as $sec)
@continue(! $sec['show'] || in_array($sec['key'], ['categories', 'banner'], true))
<div class="home-sec mx-auto" style="width:{{ (int)($sec['width'] ?? 100) }}%;margin-bottom:{{ (int)($sec['space'] ?? 0) }}px">
@if($sec['key'] === 'banner' && ($home['title'] || $home['banner']))
<div class="relative mb-6 overflow-hidden rounded-2xl bg-white" style="min-height:260px">
  @if($home['banner'])<img src="{{ asset('storage/'.$home['banner']) }}" alt="" class="home-banner block w-full object-cover">@else<div class="home-banner"></div>@endif
  @if($home['title'])<div class="absolute inset-0 flex items-center justify-center p-5 text-center" style="background:linear-gradient(135deg,rgba(4,120,87,.88),rgba(15,23,42,.8))"><h1 class="font-extrabold leading-tight text-white" style="font-size:clamp(1.9rem,5.5vw,3.8rem);text-shadow:0 3px 14px rgba(0,0,0,.4)">@foreach(explode('|', $home['title']) as $n => $t)<span class="block {{ $n === 1 ? 'text-amber-300' : '' }}">{{ trim($t) }}</span>@endforeach</h1></div>@endif
</div>
@elseif($sec['key'] === 'categories')
<div class="mb-6">@include('partials.olx-category-bar')</div>
@elseif($sec['key'] === 'search')

@elseif($sec['key'] === 'ads')
<div class="mb-6">
@include('partials.sort')
<div class="ad-grid grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-4">
@forelse($g = $ads->getCollection()->sortBy(fn($a) => $a->category?->parent?->name ?? $a->category?->name)->values() as $ad) @include("classifieds._cathead")
  <a href="{{ route('ads.show', $ad->slug) }}" class="flex min-w-0 flex-col overflow-hidden rounded-xl border border-slate-200 bg-white hover:border-slate-200 hover:shadow-lg">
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
@endif
@endsection
