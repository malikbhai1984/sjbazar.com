@php $hf = \App\Support\Home::get(); @endphp
<footer class="bg-white border-t mt-10"><div class="max-w-7xl mx-auto px-4 py-6 text-sm" style="display:flex;flex-wrap:wrap;gap:40px">
  @if((int) $hf['footer_cats'] > 0)
  <div><b>Categories</b>@foreach($navCategories->take((int) $hf['footer_cats']) as $c)<a class="block" href="{{ route('category', $c->slug) }}">{{ $c->name }}</a>@endforeach</div>
  @endif
  @foreach($hf['footer_cols'] as $col)
  <div><b>{{ $col['title'] ?? '' }}</b>@foreach(($col['links'] ?? []) as $l)<a class="block" href="{{ \App\Support\Home::url($l['url'] ?? '') }}">{{ $l['label'] ?? '' }}</a>@endforeach</div>
  @endforeach
  <div class="text-slate-500">{{ $hf['footer_text'] ?: '© '.date('Y').' '.$hf['site_name'] }}</div>
</div></footer>

<div id="janaydey-seo-links" class="mx-auto max-w-6xl px-4 py-4 text-xs text-gray-500">
@php
    $seoCities = \Illuminate\Support\Facades\Schema::hasTable("cities") ? \Illuminate\Support\Facades\DB::table("cities")->select("id", "name")->limit(15)->get() : collect();
    $seoCats = \Illuminate\Support\Facades\Schema::hasTable("categories") ? \Illuminate\Support\Facades\DB::table("categories")->select("id", "name")->limit(6)->get() : collect();
@endphp
@if($seoCities->isNotEmpty() && $seoCats->isNotEmpty())
  <div class="flex flex-wrap gap-x-3 gap-y-1.5">
    @foreach($seoCities as $c)
      @php $cSlug = \Illuminate\Support\Str::slug($c->name); @endphp
      @foreach($seoCats->take(2) as $cat)
        @php $catSlug = \Illuminate\Support\Str::slug($cat->name); @endphp
        <a href="{{ url("/{$cSlug}/{$catSlug}") }}" class="hover:underline">{{ $cat->name }} in {{ $c->name }}</a>
      @endforeach
    @endforeach
  </div>
@endif
</div>
