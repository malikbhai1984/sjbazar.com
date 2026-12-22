@extends('layouts.app')
@section('title', 'sjbazar — Buy & Sell in Pakistan')
@section('content')
@php $home = \App\Support\Home::get(); @endphp
<style>.ad-grid{grid-template-columns:repeat({{ (int) $home['mobile'] }},minmax(0,1fr))!important}@media(min-width:1024px){.ad-grid{grid-template-columns:repeat({{ (int) $home['ads'] }},minmax(0,1fr))!important}}</style>
<style>.home-banner{height:{{ (int) $home['banner_h'] }}px}.cat-grid .w-14{width:{{ (int) $home['icon'] }}px;height:{{ (int) $home['icon'] }}px}.cat-grid .w-11{width:80%;height:80%}.ad-grid .h-44{height:{{ (int) $home['ad_h'] }}px}@media(min-width:640px) and (max-width:1023px){.ad-grid{grid-template-columns:repeat(2,minmax(0,1fr))!important}}@media(max-width:1023px){.home-sec{width:100%!important}}</style>
@foreach($home['sections'] as $sec)
@continue(! $sec['show'])
<div class="home-sec mx-auto" style="width:{{ (int)($sec['width'] ?? 100) }}%;margin-bottom:{{ (int)($sec['space'] ?? 0) }}px">
@if($sec['key'] === 'banner' && ($home['title'] || $home['banner']))
<div class="mb-6 text-center">
  @if($home['banner'])<img src="{{ asset('storage/'.$home['banner']) }}" alt="" class="home-banner w-full rounded-lg mb-2 object-cover">@endif
  @if($home['title'])<h1 class="text-2xl font-bold">{{ $home['title'] }}</h1>@endif
</div>
@elseif($sec['key'] === 'categories')
<div class="mb-6">@include('partials.olx-category-bar')</div>
@elseif($sec['key'] === 'search')
<form method="GET" class="bg-white p-4 rounded-lg shadow-sm border mb-6 grid grid-cols-1 md:grid-cols-4 gap-3">
  <input type="text" name="q" value="{{ request('q') }}" placeholder="Search mobiles, cars..." class="border rounded px-3 py-2">
  <select name="city" class="border rounded px-3 py-2">
    <option value="">All Cities</option>
    @foreach($cities as $c)
      <option value="{{ $c->slug }}" @selected(request('city') === $c->slug)>{{ $c->name }}</option>
    @endforeach
  </select>
  <select name="category" class="border rounded px-3 py-2 text-sm">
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
  <button class="bg-emerald-700 text-white rounded px-4 py-2 font-medium">Search</button>
</form>
@elseif($sec['key'] === 'ads')
<div class="mb-6">
<div class="ad-grid grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
@forelse($ads as $ad)
  <a href="{{ route('ads.show', $ad->slug) }}" class="bg-white border rounded-lg overflow-hidden hover:shadow-md">
    @php $img = $ad->images->first()?->path; @endphp
    <div class="h-44 bg-slate-100 flex items-center justify-center">
      @if($img)
        <img src="{{ asset('storage/' . $img) }}" alt="{{ $ad->title }}" class="w-full h-full object-cover">
      @else
        <span class="text-slate-400 text-sm">No Photo</span>
      @endif
    </div>
    <div class="p-3">
      <div class="font-bold text-emerald-800">{{ $ad->price ? 'PKR ' . number_format($ad->price) : 'Call for Price' }}</div>
      <div class="font-medium truncate">{{ $ad->title }}</div>
      <div class="text-xs text-slate-500 mt-1">{{ $ad->city?->name }}@if($ad->area) · {{ $ad->area->name }}@endif</div>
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
@endsection
