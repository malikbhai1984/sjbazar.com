@php $ic = max(20, min(48, (int) ($home['icon'] ?? 28))); @endphp
<style>
.home-wrap{display:flex;gap:20px;align-items:flex-start}
.home-main{flex:1;min-width:0}
.home-side{display:none;width:{{ (int) ($home['side_w'] ?? 250) }}px;flex:none;background:#fff;border:1px solid #dfe6e3;border-radius:16px;overflow:hidden}
@media(min-width:900px){.home-side{display:block}}
.home-side h2{margin:0;padding:14px 16px;font-size:18px;font-weight:800}
.home-side summary,.home-side .one{display:flex;gap:10px;align-items:center;padding:10px 14px;cursor:pointer;font-weight:700;font-size:14px;border-top:1px solid #edf0f2}
.home-side img{width:{{ $ic }}px;height:{{ $ic }}px;object-fit:contain}
.home-side details a{display:block;padding:7px 24px;font-size:13px}
.home-side a:hover,.home-side summary:hover{background:#f2f4f5}
</style>
<aside class="home-side">
  <h2>Categories</h2>
  @foreach($navCategories as $c)
    @php $src = $c->icon ? (str_starts_with($c->icon, 'http') ? $c->icon : \Illuminate\Support\Facades\Storage::url($c->icon)) : null; @endphp
    @if($c->children->count())
      <details><summary>@if($src)<img src="{{ $src }}" alt="" onerror="this.remove()">@endif{{ $c->name }}</summary>
        <a href="{{ route('category', $c->slug) }}">Sab {{ $c->name }}</a>
        @foreach($c->children as $ch)<a href="{{ route('category', $ch->slug) }}">{{ $ch->name }}</a>@endforeach
      </details>
    @else
      <a class="one" href="{{ route('category', $c->slug) }}">@if($src)<img src="{{ $src }}" alt="" onerror="this.remove()">@endif{{ $c->name }}</a>
    @endif
  @endforeach
</aside>