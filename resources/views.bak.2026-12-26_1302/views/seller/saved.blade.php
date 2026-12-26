@extends("layouts.app")
@section("title", "Saved Ads — janaydey.com")
@section("content")
<h1 class="text-2xl font-bold mb-4">Saved Ads</h1>
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
@forelse($ads as $ad)
<a href="{{ route("ads.show", $ad->slug) }}" class="bg-white border rounded-lg p-4 block hover:shadow"><div class="font-bold text-emerald-800">{{ $ad->price ? "PKR " . number_format($ad->price) : "Call for Price" }}</div><div class="font-semibold">{{ $ad->title }}</div><div class="text-xs text-slate-500 mt-1">{{ $ad->city?->name }}</div></a>
@empty
<p class="text-slate-500">Koi ad save nahi kiya gaya.</p>
@endforelse
</div>
<div class="mt-4">{{ $ads->links() }}</div>
@endsection
