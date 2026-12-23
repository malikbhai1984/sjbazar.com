@extends('layouts.app')
@section('title', 'Qareeb ki ads')
@section('content')
<div class="mb-4 flex flex-wrap gap-2">@foreach($options as $o)<a href="{{ request()->fullUrlWithQuery(['km' => $o]) }}" class="rounded-full border px-4 py-2 {{ $o == $km ? 'bg-emerald-700 text-white' : 'bg-white' }}">{{ $o }} km</a>@endforeach</div>
@foreach(["$km km ke andar" => $near, ($city ? $city->name.' ki baqi ads' : 'Baqi ads') => $rest] as $head => $list)
<h2 class="mb-3 mt-6 text-xl font-bold">{{ $head }}</h2>
<div class="ad-grid grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
@forelse($list as $ad)
  <a href="{{ route('ads.show', $ad->slug) }}" class="overflow-hidden rounded-xl border bg-white">
    <div class="h-44 bg-slate-100">@if($img = $ad->images->first()?->path)<img src="{{ asset('storage/'.$img) }}" alt="{{ $ad->title }}" class="h-full w-full object-cover">@endif</div>
    <div class="p-3"><div class="text-lg font-bold">@if($ad->is_featured)<span style="display:inline-block;background:#ffce32;color:#10231c;font-size:11px;font-weight:800;padding:2px 8px;border-radius:4px">&#9733; FEATURED</span><br>@endif{{ $ad->price ? 'PKR '.number_format($ad->price) : 'Call for Price' }}</div><div>{{ $ad->title }}</div>
    <div class="text-xs text-slate-500">{{ $ad->area?->name }} {{ $ad->city?->name }}@isset($ad->km), {{ number_format($ad->km, 1) }} km @endisset<br>{{ $ad->created_at?->diffForHumans() }}</div></div>
  </a>
@empty
  <p class="col-span-full text-slate-500">Yahan abhi koi ad nahi.</p>
@endforelse
</div>
@endforeach
@endsection