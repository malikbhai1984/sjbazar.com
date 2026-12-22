@extends('layouts.app')
@section('title', $ad->title . ' — sjbazar')
@section('content')
@php
$seller = $ad->user; $cat = $ad->category;
$place = collect([$ad->area?->name, $ad->city?->name])->filter()->implode(', ');
$wa = preg_replace('/[^0-9]/', '', (string) $ad->contact_phone);
if (str_starts_with($wa, '0')) $wa = '92'.substr($wa, 1);
@endphp
<nav class="mb-3 text-sm text-slate-500"><a href="{{ route('home') }}">Home</a>
@foreach(array_filter([$cat?->parent, $cat]) as $c) › <a href="{{ route('category', $c->slug) }}">{{ $c->name }}</a>@endforeach
</nav>
<div class="grid gap-4 md:grid-cols-3">
  <div class="space-y-4 md:col-span-2 min-w-0">
    <div class="ad-detail bg-white">
      <div class="flex gap-3 overflow-x-auto snap-x">@foreach($ad->images as $img)<img src="{{ asset('storage/'.$img->path) }}" alt="{{ $ad->title }}" class="h-80 w-full shrink-0 snap-center rounded-lg bg-slate-100 object-contain">@endforeach</div>
      @if($ad->images->count() > 1)<p class="mt-1 text-center text-xs text-slate-500">{{ $ad->images->count() }} photos, side mein swipe karen</p>@endif
    </div>
    <div class="ad-detail bg-white">
      <div class="text-3xl font-extrabold">{{ $ad->price ? 'PKR '.number_format($ad->price) : 'Call for Price' }}</div>
      <h1 class="text-xl">{{ $ad->title }}</h1>
      <div class="mt-2 flex justify-between text-sm text-slate-500"><span>{{ $place }}</span><span>{{ $ad->created_at?->diffForHumans() }}</span></div>
    </div>
    <div class="ad-detail bg-white">
      <h2 class="mb-3 text-lg font-bold">Details</h2>
      <dl class="grid gap-x-8 sm:grid-cols-2 text-sm">@foreach(array_filter(['Condition' => ucfirst($ad->condition)] + (array) $ad->category_values) as $k => $v)<div class="flex justify-between border-b py-2"><dt class="text-slate-500">{{ $k }}</dt><dd class="font-bold">{{ $v }}</dd></div>@endforeach</dl>
      <h2 class="mb-2 mt-5 text-lg font-bold">Description</h2>
      <p class="whitespace-pre-line break-words">{{ $ad->description }}</p>
    </div>
  </div>
  <aside class="ad-detail bg-white self-start space-y-3">
    <p class="text-xs text-slate-500">Posted by</p>
    <p class="text-lg font-bold">{{ $seller?->name }}</p>
    <p class="text-sm text-slate-500">Member since {{ $seller?->created_at?->format('Y') }}<br>Active ads: {{ \App\Models\Ad::where('user_id', $ad->user_id)->where('status', 'active')->count() }}</p>
    @if($ad->contact_phone)
      <details><summary class="cursor-pointer rounded-lg bg-emerald-700 py-3 text-center font-bold text-white">Show phone number</summary><a href="tel:{{ $ad->contact_phone }}" class="block py-2 text-center text-lg font-bold">{{ $ad->contact_phone }}</a></details>
      <a href="https://wa.me/{{ $wa }}?text={{ urlencode('Hi, interested in: '.$ad->title) }}" target="_blank" rel="noopener" class="block rounded-lg border-2 border-emerald-700 py-3 text-center font-bold">Chat (WhatsApp)</a>
    @endif
    @auth<form method="POST" action="{{ route('ads.favorite', $ad) }}">@csrf<button class="w-full rounded-lg border py-2">Save Ad</button></form>@endauth
  </aside>
</div>
@endsection