@php
$s = \App\Support\Home::get();
$hex = fn ($v) => preg_match('/^#[0-9a-fA-F]{6}$/', (string) $v) ? $v : null;
$d = fn ($type, $label, $side, $icon = '') => compact('type', 'label', 'side', 'icon');
$bar = array_values($s['bar'] ?? []) ?: array_merge([$d('logo', $s['site_name'], 'left'), $d('categories', 'Categories', 'left', '☰'), $d('near', 'Near me', 'right', '📍'), $d('myads', 'Meri ads', 'right'), $d('post', 'Ad lagayen', 'right'), $d('logout', 'Logout', 'right'), $d('login', 'Login', 'right'), $d('register', 'Register', 'right')], array_map(fn ($m) => $d('link', $m['label'] ?? '', 'left') + ['url' => $m['url'] ?? '/', 'show' => $m['show'] ?? true], array_values($s['menu'] ?? [])));
$routes = ['post' => 'seller.create', 'myads' => 'seller.ads', 'saved' => 'saved', 'login' => 'login', 'register' => 'register'];
@endphp
<style>
header .hb{color:var(--c,#fff)!important;background:var(--bg,transparent)!important;font-weight:700;padding:7px 10px;border-radius:99px;border:2px solid transparent}
header .hb.button{background:var(--bg,#ffce32)!important;color:var(--c,#10231c)!important;padding:7px 18px}
header .hb.outline{border-color:currentColor}
header .hb:hover{background:var(--h,rgba(255,255,255,.18))!important}
</style>
<header class="bg-white"><div class="mx-auto flex flex-wrap items-center justify-between gap-2 px-4 py-3">
@foreach(['left', 'right'] as $side)
<div class="flex flex-wrap items-center gap-2">
@foreach($bar as $it)
  @php
  $t = $it['type'] ?? '';
  $need = in_array($t, ['post', 'myads', 'saved', 'logout']) ? auth()->check() : (in_array($t, ['login', 'register']) ? auth()->guest() : true);
  $look = ($it['look'] ?? '') ?: ($t === 'post' ? 'button' : 'plain');
  $css = collect(['--c' => $hex($it['color'] ?? ''), '--bg' => $hex($it['bg'] ?? ''), '--h' => $hex($it['hover'] ?? '')])->filter()->map(fn ($v, $k) => "$k:$v")->implode(';').';font-size:'.((int) ($it['size'] ?? 0) ?: ($t === 'logo' ? 28 : 14)).'px';
  $text = trim(($it['icon'] ?? '').' '.($it['label'] ?? ''));
  $href = $t === 'logo' ? route('home') : ($t === 'link' ? \App\Support\Home::url($it['url'] ?? '') : (isset($routes[$t]) && Route::has($routes[$t]) ? route($routes[$t]) : url($t === 'saved' ? '/saved-ads' : '/')));
  @endphp
  @continue(($it['side'] ?? 'right') !== $side || ! ($it['show'] ?? true) || ! $need || $text === '')
@if($t === 'logo' && file_exists(public_path('images/jd-logo.png')))
<a href="{{ route('home') }}"><img src="{{ asset('images/jd-logo.png') }}" alt="janaydey.com" style="height:52px;width:52px"></a>
@continue
@endif
  @if($t === 'categories')<button type="button" class="hb {{ $look }}" style="{{ $css }}" onclick="document.body.classList.add('side-open')">{{ $text }}</button>
  @elseif($t === 'near')<button type="button" class="hb {{ $look }}" style="{{ $css }}" onclick="navigator.geolocation.getCurrentPosition(p=>location.href='{{ url('/near-me') }}?lat='+p.coords.latitude.toFixed(3)+'&lng='+p.coords.longitude.toFixed(3),()=>alert('Location ki ijazat dein'))">{{ $text }}</button>
  @elseif($t === 'logout')<form method="POST" action="{{ route('logout') }}">@csrf<button class="hb {{ $look }}" style="{{ $css }}">{{ $text }}</button></form>
  @else<a href="{{ $href }}" class="hb {{ $look }}" style="{{ $css }}" @if($t === 'login') onclick="if(window.openOlxAuthModal){openOlxAuthModal('login');return false}" @elseif($t === 'register') onclick="if(window.openOlxAuthModal){openOlxAuthModal('register');return false}" @endif>{{ $text }}</a>
  @endif
@endforeach
</div>
@endforeach
</div></header>
@php
$sel = ['page' => 'body', 'header' => 'header', 'footer' => 'footer', 'headings' => 'main h1,main h2', 'text' => 'main,main p', 'links' => 'main a', 'buttons' => 'main button', 'cards' => '.ad-grid>a,.ad-detail,.home-side,.cat-grid a', 'inputs' => 'main input,main select,main textarea'];
$css = '';
foreach ($s['styles'] ?? [] as $r) {
    $q = $sel[$r['el'] ?? ''] ?? null;
    if (! $q || (($r['page'] ?? 'all') !== 'all' && ! request()->routeIs($r['page']))) continue;
    $rule = ($hex($r['color'] ?? '') ? "color:{$r['color']}!important;" : '').($hex($r['bg'] ?? '') ? "background:{$r['bg']}!important;" : '').((int) ($r['size'] ?? 0) ? 'font-size:'.(int) $r['size'].'px!important;' : '').(($r['hide'] ?? false) ? 'display:none!important;' : '');
    $css .= "html body :is($q){{$rule}}";
    if ($hex($r['hover'] ?? '')) $css .= "html body :is($q):hover{background:{$r['hover']}!important}";
}
@endphp
<style>{!! $css !!}</style>
<style>
@if(preg_match('/^#[0-9a-fA-F]{6}$/', (string) ($s['bar_bg'] ?? '')))html body header{background:{{ $s['bar_bg'] }}!important}@endif
@if((int) ($s['bar_h'] ?? 0))html body header>div{min-height:{{ (int) $s['bar_h'] }}px;align-content:center;padding-top:4px;padding-bottom:4px}@endif
@if((int) ($s['bar_w'] ?? 0) >= 300)html body header>div{max-width:{{ (int) $s['bar_w'] }}px!important}@endif
</style>
