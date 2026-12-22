@php
$s = \App\Support\Home::get();
$rows = array_values($s['strip'] ?? []);
if (! $rows) {
    $names = ['Mobiles', 'Vehicles', 'Property for Sale', 'Property for Rent', 'Electronics & Home Appliances', 'Bikes', 'Business, Industrial & Agriculture', 'Services', 'Jobs', 'Animals', 'Furniture & Home Decor', 'Fashion & Beauty', 'Books, Sports & Hobbies', 'Kids'];
    $rows = \App\Models\Category::whereNull('parent_id')->whereIn('name', $names)->get()->sortBy(fn ($c) => array_search($c->name, $names))->map(fn ($c) => ['cat' => $c->id])->values()->all();
}
$cats = \App\Models\Category::where('is_active', true)->whereIn('id', array_column($rows, 'cat'))->get()->keyBy('id');
$size = (int) ($s['strip_size'] ?? 0) ?: 64;
$bg = preg_match('/^#[0-9a-fA-F]{6}$/', (string) ($s['strip_bg'] ?? '')) ? $s['strip_bg'] : '#ffffff';
@endphp
@if(($s['strip_on'] ?? true) && $cats->count())
<style>
.strip{display:grid;grid-template-columns:repeat(auto-fill,minmax({{ max(78, $size + 24) }}px,1fr));gap:10px;background:{{ $bg }};border-radius:16px;padding:14px;margin-bottom:20px}
.strip a{display:flex;flex-direction:column;align-items:center;gap:6px;text-align:center;font-size:13px;font-weight:700;line-height:1.3;padding:6px;border-radius:12px}
.strip a:hover{background:rgba(0,0,0,.06)}
.strip i{width:{{ $size }}px;height:{{ $size }}px;max-width:100%;border-radius:50%;background:#e6f2ee;display:flex;align-items:center;justify-content:center;overflow:hidden;font-style:normal;font-size:{{ (int) ($size / 2.5) }}px}
.strip img{width:100%;height:100%;object-fit:contain}
</style>
<nav class="strip" aria-label="Categories">
@foreach($rows as $r)
  @continue(! ($r['show'] ?? true) || ! ($c = $cats->get($r['cat'] ?? 0)))
  @php
  $img = $r['image'] ?? null;
  $img = (is_array($img) ? reset($img) : $img) ?: $c->icon;
  $name = ($r['label'] ?? '') ?: $c->name;
  @endphp
  <a href="{{ route('category', $c->slug) }}"><i>@if($img)<img src="{{ str_starts_with($img, 'http') ? $img : asset('storage/'.$img) }}" alt="">@else{{ mb_substr($name, 0, 1) }}@endif</i>{{ $name }}</a>
@endforeach
</nav>
@endif