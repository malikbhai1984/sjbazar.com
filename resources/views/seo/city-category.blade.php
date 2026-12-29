@extends("layouts.app")

@section("title", $title)

@push("meta")
<meta name="description" content="{{ $description }}">
<link rel="canonical" href="{{ $canonical }}">
<meta name="robots" content="{{ $robots ?? 'index, follow' }}">
@endpush

@section("content")
<div class="mx-auto max-w-6xl px-4 py-6">
    <h1 class="text-2xl font-bold">{{ $catName }} in {{ $cityName }}</h1>
    <p class="mt-2 text-sm text-gray-600">
        {{ $cityName }} mein {{ $catName }} ke verified aur free classified ads — janaydey.com (OLX alternative in Pakistan).
    </p>

    <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 md:grid-cols-3">
        @forelse($ads as $ad)
            <a href="{{ url("/ads/" . $ad->slug) }}" class="block rounded border p-3 hover:shadow">
                <h2 class="font-semibold">{{ $ad->title }}</h2>
                <p class="mt-1 text-sm">Rs {{ number_format((float) $ad->price) }}</p>
            </a>
        @empty
            <p class="col-span-full text-gray-500">
                Abhi is city aur category mein ads kam hain. <a href="{{ url("/post-ad") }}" class="underline">Pehla ad free post karein</a>.
            </p>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $ads->links() }}
    </div>
</div>
@endsection