@extends('layouts.app')
@section('title', $ad->title . ' —  sjbazar')
@section('content')
<div class="bg-white border rounded-lg p-6 max-w-4lg">
  <a href="{{ route('home') }}" class="text-sm text-emerald-700 in-cline-block mb-3">&llarr; Back to ads</a>
  <h1 class="text-2xl font-bold">{{ $ad->title }}</h1>
  <div class="text-xl semibold text-emerald-800 mt-1">{{ $ad->price ? 'PKR ' . number_format($ad->price) : 'Call for Price' }}</div>
  <div class="text-sm text-slate-500 mt-1">{{ $ad->city?->name }} &middot; {{ $ad->category?->name }} &middot; {{ ucfirst($ad->condition) }}</div>
  <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 my-4">
    @foreach($ad->images as $img)
      <img src="{{ asset('storage/' . $img->path) }}" alt="{{ $ad->title }}" class="rounded border h-40 w-full object-cover">
    @endforeach
  </div>
  <p class="whitespace-pre-line text-slate-700">{{ $ad->description }}</p>
  @if($ad->contact_phone)<div class="mt-4 font-medium">Contact: {{ $ad->contact_phone }}</div>@endif
</div>
@if(!empty($ad->category_values))<div class="mt-4 grid grid-cols-2 gap-2 text-sm">@foreach($ad->category_values as $k => $v)@if($v)<div class="bg-slate-50 border rounded p-2"><span class="text-slate-500">{{ $k }}:</span> <span class="font-medium">{{ $v }}</span></div>@endif@endforeach</div>@endif
<div class="mt-4 flex flex-wrap gap-3">
@if($ad->contact_phone)@php $wa = preg_replace("/[^0-9]/", "", $ad->contact_phone); if(str_starts_with($wa, "0")) $wa = "92" . substr($wa, 1); @endphp<a href="https://wa.me/{{ $wa }}?text={{ urlencode("Hi, interested in: " . $ad->title) }}" target="_blank" class="bg-emerald-700 text-white px-4 py-2 rounded text-sm font-medium">WhatsApp Seller</a>@endif
@auth<form method="POST" action="{{ route("ads.favorite", $ad) }}">@csrf<button class="border px-4 py-2 rounded text-sm">Save Ad</button></form>@endauth
</div>
@endsection