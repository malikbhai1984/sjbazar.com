@extends("layouts.app")
@section("title", "My Ads — janaydey.com")
@section("content")
<div class="flex items-center justify-between mb-4"><h1 class="text-2xl font-bold">My Ads</h1><a href="{{ route("seller.create") }}" class="bg-emerald-700 text-white px-4 py-2 rounded text-sm font-medium">+ Post New Ad</a></div>
<div class="bg-white border rounded-lg divide-y">
@forelse($ads as $ad)
<div class="p-4 flex flex-wrap items-center justify-between gap-3">
<div><div class="font-semibold">{{ $ad->title }}</div><div class="text-xs text-slate-500">{{ $ad->city?->name }} · {{ $ad->category?->name }} · {{ $ad->price ? "PKR " . number_format($ad->price) : "Call for Price" }} · <span class="uppercase font-medium">{{ $ad->status }}</span></div></div>
<div class="flex items-center gap-2">
<a href="{{ route('seller.edit', $ad) }}" class="px-3 py-1.5 border border-emerald-700 text-emerald-700 rounded text-xs font-bold">&#9998; Edit</a>
@if($ad->status !== "sold")<form method="POST" action="{{ route("seller.sold", $ad) }}">@csrf @method("PATCH")<button class="px-3 py-1.5 border rounded text-xs">Mark Sold</button></form>@endif
<form method="POST" action="{{ route("seller.destroy", $ad) }}" onsubmit="return confirm('Delete this ad?')">@csrf @method("DELETE")<button class="px-3 py-1.5 border border-red-300 text-red-700 rounded text-xs">Delete</button></form>
</div></div>
@empty
<div class="p-6 text-slate-500">Abhi koi ad post nahi hua.</div>
@endforelse
</div>
<div class="mt-4">{{ $ads->links() }}</div>
@endsection

@if (session('ad_posted') || request()->boolean('posted'))
<script>
  if (typeof gtag === 'function') {
    gtag('event', 'conversion', {
        'send_to': 'AW-18658146767/LTknCLTXmdUdEM_z8sBF',
        'value': 1.0,
        'currency': 'PKR'
    });
  }
</script>
@endif
