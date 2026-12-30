<form method="GET" action="{{ url('/') }}" class="ox-s">
<select name="city"><option value="">📍 Pakistan</option>@foreach($cities as $c)<option value="{{ $c->slug }}">{{ $c->name }}</option>@endforeach</select>
<input type="search" name="q" placeholder="Cars, Mobile Phones aur bohat kuch talash karein...">
<button>🔍 Search</button>
</form>
@if(file_exists(public_path('images/jd-banner.jpg')))
<img src="{{ asset('images/jd-banner.jpg') }}" alt="janaydey.com - Buy, Sell, Discover" style="display:block;width:100%;max-width:640px;height:auto;margin:0 auto 18px;border-radius:12px">
@include('partials.share-site')
@endif
@php $em = ['mobiles'=>'📱','vehicles'=>'🚗','property-for-sale'=>'🏠','property-for-rent'=>'🔑','electronics-home-appliances'=>'📷','bikes'=>'🏍️','business-industrial-agriculture'=>'🚜','services'=>'🛠️','jobs'=>'💼','animals'=>'🐓','furniture-home-decor'=>'🛋️','fashion-beauty'=>'👗','books-sports-hobbies'=>'📚','kids'=>'🧸']; @endphp
<div class="ox-g">
@foreach($navCategories ?? [] as $k)
<a href="{{ route('category', $k->slug) }}">@if($k->icon)<img src="{{ str_starts_with($k->icon, 'http') ? $k->icon : asset('storage/'.$k->icon) }}" alt="">@else<i>{{ $em[$k->slug] ?? '🏷️' }}</i>@endif<span>{{ $k->name }}</span></a>
@endforeach
</div>
@foreach($navCategories ?? [] as $cat)
@php $ids = \App\Models\Category::where('parent_id', $cat->id)->pluck('id')->push($cat->id);
$rows = \App\Models\Ad::with(['city','area','images'])->where('status','active')->whereIn('category_id', $ids)->latest()->limit(8)->get(); @endphp
@if($rows->count())
<div class="ox-h"><h2>{{ $cat->name }}</h2><a href="{{ route('category', $cat->slug) }}">View More ›</a></div>
<div class="ox-r">
@foreach($rows as $a)
<a class="ox-c" href="{{ route('ads.show', $a->slug) }}">
@if($a->images->first())<img src="{{ asset('storage/'.$a->images->first()->path) }}" alt="{{ $a->title }}" loading="lazy">@else<span class="ox-n">No Photo</span>@endif
<b>Rs {{ number_format($a->price) }}</b><span>{{ $a->title }}</span><small>{{ collect([$a->area?->name, $a->city?->name])->filter()->implode(', ') }} · {{ $a->created_at->diffForHumans() }}</small>
</a>
@endforeach
</div>
@endif
@endforeach
<style>
main form.ox-s{background:#fff!important;padding:12px!important;border:1px solid #e2e8f0!important;border-radius:12px!important}main form.ox-s::before{display:none!important}main form.ox-s button{background:#064e3b!important;color:#fff!important}
.ox-s{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:16px}
.ox-s select,.ox-s input{border:2px solid #064e3b;border-radius:8px;padding:12px;background:#fff;min-width:0}
.ox-s select{width:220px}.ox-s input{flex:1 1 200px}
.ox-s button{font-weight:700;border-radius:8px;padding:12px 24px}
.ox-h{display:flex;justify-content:space-between;align-items:center;margin:22px 0 10px}
.ox-h h2{font-size:20px;font-weight:800}.ox-h a{color:#047857;font-weight:700}
.ox-r{display:flex;gap:12px;overflow-x:auto;scroll-snap-type:x mandatory;padding-bottom:6px}
.ox-c{flex:0 0 calc(25% - 9px);min-width:0;display:flex;flex-direction:column;background:#fff;border:1px solid #e2e8f0;border-radius:10px;overflow:hidden;scroll-snap-align:start}
.ox-c img,.ox-n{width:100%;aspect-ratio:4/3;object-fit:cover;background:#f1f5f9;display:flex;align-items:center;justify-content:center;color:#94a3b8}
.ox-c b,.ox-c>span:not(.ox-n),.ox-c small{padding:2px 10px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.ox-c b{font-size:17px;padding-top:8px}.ox-c small{color:#64748b;padding-bottom:8px}
.ox-g{display:grid;grid-template-columns:repeat(7,1fr);gap:14px 8px}.ox-g a{display:flex;flex-direction:column;align-items:center;text-align:center;font-size:13px;font-weight:600;gap:6px}.ox-g img{width:56px;height:56px;object-fit:contain}.ox-g i{font-style:normal;font-size:40px;line-height:56px}
@media(max-width:640px){.ox-g{grid-template-columns:repeat(4,1fr)}.ox-c{flex-basis:46%}.ox-s select,.ox-s button{width:100%}}
</style>
