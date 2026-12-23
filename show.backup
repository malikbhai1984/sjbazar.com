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
      @if($ad->images->count())
@php $urls = $ad->images->map(fn ($i) => asset('storage/'.$i->path))->values(); $n = $urls->count(); @endphp
<div id="gal" class="relative select-none">
  <div class="relative flex items-center justify-center overflow-hidden rounded-xl bg-slate-900" style="height:min(75vw,480px)">
    <img id="galImg" src="{{ $urls[0] }}" alt="{{ $ad->title }}" class="max-h-full max-w-full object-contain" draggable="false">
    <span id="galNum" class="absolute right-3 top-3 rounded-full bg-black/60 px-3 py-1 text-sm font-semibold text-white">1/{{ $n }}</span>
    @if($n > 1)
    <button type="button" id="galPrev" aria-label="Pichli photo" class="absolute left-3 top-1/2 flex h-12 w-12 -translate-y-1/2 items-center justify-center rounded-full bg-white/90 text-3xl font-bold leading-none shadow hover:bg-white">&#8249;</button>
    <button type="button" id="galNext" aria-label="Agli photo" class="absolute right-3 top-1/2 flex h-12 w-12 -translate-y-1/2 items-center justify-center rounded-full bg-white/90 text-3xl font-bold leading-none shadow hover:bg-white">&#8250;</button>
    @endif
  </div>
  @if($n > 1)
  <div id="galThumbs" class="mt-2 flex gap-2 overflow-x-auto pb-1">@foreach($urls as $k => $u)<img src="{{ $u }}" data-i="{{ $k }}" alt="" class="h-16 w-20 shrink-0 cursor-pointer rounded border-2 border-transparent object-cover">@endforeach</div>
  @endif
</div>
<script>
(function () {
  var g = document.getElementById('gal'); if (!g) return;
  var urls = @json($urls), i = 0, x0 = null;
  var img = document.getElementById('galImg'), num = document.getElementById('galNum');
  var th = document.querySelectorAll('#galThumbs img');
  function show(k) {
    i = (k + urls.length) % urls.length;
    img.src = urls[i];
    num.textContent = (i + 1) + '/' + urls.length;
    th.forEach(function (t, j) { t.style.borderColor = j === i ? '#047857' : 'transparent'; });
  }
  var p = document.getElementById('galPrev'), n = document.getElementById('galNext');
  if (p) p.onclick = function () { show(i - 1); };
  if (n) n.onclick = function () { show(i + 1); };
  th.forEach(function (t) { t.onclick = function () { show(+t.dataset.i); }; });
  document.addEventListener('keydown', function (e) {
    if (/INPUT|TEXTAREA|SELECT/.test(e.target.tagName) || urls.length < 2) return;
    if (e.key === 'ArrowLeft') show(i - 1);
    if (e.key === 'ArrowRight') show(i + 1);
  });
  g.addEventListener('touchstart', function (e) { x0 = e.touches[0].clientX; }, { passive: true });
  g.addEventListener('touchend', function (e) {
    if (x0 === null || urls.length < 2) return;
    var d = e.changedTouches[0].clientX - x0;
    if (Math.abs(d) > 40) show(i + (d < 0 ? 1 : -1));
    x0 = null;
  });
  show(0);
})();
</script>
@else
<div class="flex h-48 items-center justify-center rounded-xl bg-slate-100 text-slate-400">Photo nahi lagayi gayi</div>
@endif
      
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