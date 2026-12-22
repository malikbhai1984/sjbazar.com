@php
$ads = \App\Models\Ad::withTrashed()->with(['category', 'city'])->where('user_id', $user->id)->latest()->get();
$saved = \App\Models\Favorite::where('user_id', $user->id)->count();
$log = \App\Models\Activity::where('user_id', $user->id)->latest()->latest('id')->limit(200)->get();
@endphp
<div style="font-size:14px;line-height:1.7">
  <p><b>{{ $user->name }}</b><br>{{ $user->email }}<br>Account bana: {{ $user->created_at }}<br>
  Kul ads: {{ $ads->count() }}, active: {{ $ads->whereNull('deleted_at')->where('status', 'active')->count() }}, sold: {{ $ads->where('status', 'sold')->count() }}, delete hui: {{ $ads->whereNotNull('deleted_at')->count() }}, saved: {{ $saved }}</p>
  <h3 style="font-weight:700;margin-top:16px">Ads</h3>
  @forelse($ads as $ad)
    <div style="border-bottom:1px solid #8884;padding:6px 0"><b>{{ $ad->title }}</b> ({{ $ad->deleted_at ? 'delete '.$ad->deleted_at : $ad->status }})<br>
    {{ $ad->category?->name }}, {{ $ad->city?->name }}, PKR {{ number_format((float) $ad->price) }}, {{ $ad->contact_phone }}, {{ $ad->created_at }}</div>
  @empty <p>Koi ad nahi.</p> @endforelse
  <h3 style="font-weight:700;margin-top:16px">Activity (aakhri 200)</h3>
  @forelse($log as $l)<div>{{ $l->created_at }}: <b>{{ $l->action }}</b> {{ $l->detail }}</div>@empty <p>Abhi koi record nahi.</p>@endforelse
</div>