@extends('layouts.app')
@section('title', $category->name.' in Pakistan')
@section('content')
<h1 class="text-2xl font-bold mb-4">{{ $category->name }} in Pakistan ({{ $ads->total() }})</h1>
<div style="display:flex;flex-wrap:wrap;gap:16px;align-items:flex-start">
  <aside class="bg-white border rounded-lg p-4 text-sm" style="flex:1 1 220px;max-width:100%">
    <a href="{{ route('category', $parent->slug) }}" class="font-bold block mb-2">{{ $parent->name }}</a>
    @foreach($parent->children()->where('is_active', true)->orderBy('sort_order')->get() as $child)
      <a href="{{ route('category', $child->slug) }}" class="block py-1 {{ $child->id === $category->id ? 'font-bold text-emerald-700' : '' }}">{{ $child->name }}</a>
    @endforeach
    <form class="mt-4 space-y-2">
      <select name="city" class="w-full border rounded px-2 py-1">
        <option value="">All Pakistan</option>
        @foreach($cities as $c)<option value="{{ $c->id }}" @selected(request('city') == $c->id)>{{ $c->name }} ({{ $counts[$c->id] }})</option>@endforeach
      </select>
      <input type="number" name="min" value="{{ request('min') }}" placeholder="Min price" class="w-full border rounded px-2 py-1">
      <input type="number" name="max" value="{{ request('max') }}" placeholder="Max price" class="w-full border rounded px-2 py-1">
      <select name="sort" class="w-full border rounded px-2 py-1">
        <option value="">Newest</option>
        <option value="low" @selected(request('sort') === 'low')>Price: low to high</option>
        <option value="high" @selected(request('sort') === 'high')>Price: high to low</option>
      </select>
      <button class="w-full bg-emerald-700 text-white rounded py-1.5">Apply</button>
    </form>
  </aside>
  <div style="flex:4 1 300px;display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:12px">
    @forelse($ads as $ad)
      <a href="{{ route('ads.show', $ad->slug) }}" class="bg-white border rounded-lg overflow-hidden">
        @if($img = $ad->images->first()?->path)<img src="{{ asset('storage/'.$img) }}" alt="{{ $ad->title }}" class="w-full h-40 object-cover">@else<div class="h-40 bg-slate-100"></div>@endif
        <div class="p-3"><b>{{ $ad->price ? 'PKR '.number_format($ad->price) : 'Call for Price' }}</b><div class="truncate">{{ $ad->title }}</div><div class="text-xs text-slate-500">{{ $ad->city?->name }}</div></div>
      </a>
    @empty
      <p>Is category mein abhi koi ad nahi.</p>
    @endforelse
  </div>
</div>
<div class="mt-4">{{ $ads->links() }}</div>
@endsection