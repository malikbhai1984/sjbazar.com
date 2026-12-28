@extends('layouts.app')
@section('title', $category->name.' in Pakistan')
@section('content')
@php
$brands = match($parent->slug) {
 'mobiles' => ['iPhone','Samsung','Infinix','Tecno','Vivo','OPPO','Itel','Realme','Huawei','Nokia','OnePlus','QMobile','Sony','VGO TEL','Motorola','Honor','ZTE','Dcode','Xiaomi','LG','Calme','Sparx','Nothing','HTC','Lenovo','Alcatel','Asus','TCL','Google','Sharp','BlackBerry','Meizu','Haier'],
 'vehicles' => ['Suzuki','Toyota','Honda','Daihatsu','Hyundai','KIA','Nissan','Changan','MG','Mitsubishi','Mazda','BMW','Audi','Mercedes','Proton','DFSK','Prince','FAW'],
 'bikes' => ['Honda','Yamaha','Suzuki','United','Road Prince','Unique','Super Power','Metro','Crown','Ravi'],
 default => [] };
$link = fn ($b) => request()->fullUrlWithQuery(['brand' => $b, 'sort' => $b ? 'relevant' : null, 'page' => null]);
$az = collect($brands)->sort(SORT_NATURAL | SORT_FLAG_CASE)->groupBy(fn ($b) => strtoupper($b[0]));
@endphp
<h1 class="text-2xl font-bold mb-3">{{ request('brand') }} {{ $category->name }} in Pakistan ({{ $ads->total() }})</h1>
<div class="cx">
<aside class="cx-side">
<b>Categories</b>
<a href="{{ route('category', $parent->slug) }}">{{ $parent->name }}</a>
@foreach($parent->children()->where('is_active', true)->orderBy('sort_order')->get() as $ch)
<a class="sub {{ $ch->id === $category->id ? 'on' : '' }}" href="{{ route('category', $ch->slug) }}">{{ $ch->name }} ({{ \App\Models\Ad::where('status','active')->where('category_id', $ch->id)->count() }})</a>
@endforeach
<b>Location</b>
<a href="{{ request()->fullUrlWithQuery(['city' => null, 'page' => null]) }}">All Pakistan</a>
@foreach($cities as $c)@if($counts[$c->id] ?? 0)<a class="sub {{ request('city') == $c->id ? 'on' : '' }}" href="{{ request()->fullUrlWithQuery(['city' => $c->id, 'page' => null]) }}">{{ $c->name }} ({{ $counts[$c->id] }})</a>@endif @endforeach
</aside>
<div class="cx-main">
@if($brands)
<div class="cx-chips">
@if(request('brand'))<a class="on" href="{{ $link(null) }}">{{ request('brand') }} ✕</a>@endif
@foreach(array_slice($brands, 0, 10) as $b)<a href="{{ $link($b) }}">{{ $b }}</a>@endforeach
</div>
<details class="cx-az"><summary>View All (A – Z)</summary>
@foreach($az as $letter => $list)<div><b>{{ $letter }}</b>@foreach($list as $b)<a href="{{ $link($b) }}">{{ $b }}</a>@endforeach</div>@endforeach
</details>
@endif
@forelse($ads as $ad)
@php $p = preg_replace('/[^0-9]/', '', (string) $ad->contact_phone); $wa = str_starts_with($p, '0') ? '92'.substr($p, 1) : $p; @endphp
<div class="cx-ad">
<a class="img" href="{{ route('ads.show', $ad->slug) }}">@if($ad->images->first())<img src="{{ asset('storage/'.$ad->images->first()->path) }}" alt="{{ $ad->title }}" loading="lazy">@else No Photo @endif</a>
<div class="info">
<a href="{{ route('ads.show', $ad->slug) }}">@if($ad->is_featured)<em>Featured</em>@endif<strong>Rs {{ number_format($ad->price) }}</strong><span>{{ $ad->title }}</span></a>
<small>{{ collect([$ad->area?->name, $ad->city?->name])->filter()->implode(', ') }} · {{ $ad->created_at->diffForHumans() }}</small>
@if($p)<div class="btns"><a href="tel:{{ $p }}">📞 Call</a><a class="wa" target="_blank" rel="noopener nofollow" href="https://wa.me/{{ $wa }}">💬 WhatsApp</a></div>@endif
</div>
</div>
@empty
<p>Is mein abhi koi ad nahi.</p>
@endforelse
<div class="mt-4">{{ $ads->links() }}</div>
</div>
</div>
<style>
section:has(.cat-grid){display:none}
.cx{display:flex;gap:16px;align-items:flex-start}.cx-side{width:230px;flex:none;background:#fff;border:1px solid #e2e8f0;border-radius:10px;padding:14px;font-size:14px}
.cx-side b,.cx-side a{display:block;padding:4px 0}.cx-side b{margin-top:8px}.cx-side .sub{padding-left:12px;color:#475569}.cx-side .on{color:#047857;font-weight:800}
.cx-main{flex:1;min-width:0}.cx-chips{display:flex;gap:8px;overflow-x:auto;padding-bottom:6px}
.cx-chips a,.cx-az a{flex:none;border:1px solid #cbd5e1;background:#fff;border-radius:8px;padding:6px 14px;font-size:14px}.cx-chips .on{background:#064e3b;color:#fff}
.cx-az{margin:6px 0 12px}.cx-az summary{cursor:pointer;color:#047857;font-weight:700}.cx-az div{display:flex;flex-wrap:wrap;gap:6px;align-items:center;margin-top:8px}.cx-az b{width:22px}
.cx-ad{display:flex;background:#fff;border:1px solid #e2e8f0;border-radius:10px;overflow:hidden;margin-bottom:12px}
.cx-ad .img{width:240px;flex:none;aspect-ratio:4/3;background:#f1f5f9;display:flex;align-items:center;justify-content:center;color:#94a3b8;align-self:flex-start}.cx-ad img{width:100%;height:100%;object-fit:cover}
.cx-ad .info{flex:1;min-width:0;padding:12px;display:flex;flex-direction:column;gap:6px}.cx-ad strong{display:block;font-size:19px}.cx-ad span{display:block}.cx-ad small{color:#64748b}
.cx-ad em{font-style:normal;background:#ffce32;font-size:11px;font-weight:800;padding:2px 8px;border-radius:4px}
.cx-ad .btns{display:flex;gap:8px;flex-wrap:wrap}.cx-ad .btns a{border:1px solid #064e3b;border-radius:8px;padding:8px 14px;font-weight:700}.cx-ad .btns .wa{background:#064e3b;color:#fff}
@media(max-width:700px){.cx{flex-direction:column}.cx-side,.cx-main{width:100%}.cx-main{order:-1}.cx-ad .img{width:120px}.cx-ad strong{font-size:16px}}
</style>
@endsection
