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

