@php $same = $ad->price > 0 ? \App\Models\Ad::with('images')->where('status','active')->where('id','!=',$ad->id)->where('category_id',$ad->category_id)->whereBetween('price',[$ad->price*0.75,$ad->price*1.25])->limit(6)->get() : collect(); @endphp
@if($same->count())
<div class="rounded-xl border bg-white p-4 mt-4">
<h2 class="mb-3 text-lg font-bold">Isi price mein</h2>
@foreach($same as $s)
<a href="{{ route('ads.show',$s->slug) }}" class="flex gap-3 border-b py-2">
@if($s->images->first())<img src="{{ asset('storage/'.$s->images->first()->path) }}" style="width:80px;height:64px;object-fit:cover">@endif
<div><b>Rs {{ number_format($s->price) }}</b><div>{{ $s->title }}</div></div>
</a>
@endforeach
</div>
@endif
