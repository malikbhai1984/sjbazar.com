@extends('layouts.app')
@section('title', $user->name.' ki ads')
@section('content')
<div class="mb-4 rounded-xl border bg-white p-5"><h1 class="text-2xl font-bold">{{ $user->name }}</h1><p class="text-sm text-slate-500">Member since {{ $user->created_at?->format('Y') }} · Active ads {{ $ads->total() }} · Seller ID {{ $user->id }}</p></div>
@include('partials.sort')
<div class="ad-grid grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
@forelse($ads as $ad)
  <a href="{{ route('ads.show', $ad->slug) }}" class="overflow-hidden rounded-xl border bg-white">
    <div class="h-44 bg-slate-100">@if($img = $ad->images->first()?->path)<img src="{{ asset('storage/'.$img) }}" alt="{{ $ad->title }}" class="h-full w-full object-cover">@endif</div>
    <div class="p-3">@if($ad->is_featured)<span style="display:inline-block;background:#ffce32;color:#10231c;font-size:11px;font-weight:800;padding:2px 8px;border-radius:4px">&#9733; FEATURED</span><br>@endif<div class="text-lg font-bold">{{ $ad->price ? 'PKR '.number_format($ad->price) : 'Call for Price' }}</div><div>{{ $ad->title }}</div>
    <div class="text-xs text-slate-500">{{ collect([$ad->area?->name, $ad->city?->name])->filter()->implode(', ') }}<br>{{ $ad->created_at?->diffForHumans() }}</div></div>
  </a>
@empty
  <p class="col-span-full text-slate-500">Is seller ki koi active ad nahi.</p>
@endforelse
</div>
<div class="mt-6">{{ $ads->links() }}</div>
@endsection