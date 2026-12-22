@php
$s = \App\Support\Home::get();
$col = fn ($k, $d) => preg_match('/^#[0-9a-fA-F]{6}$/', (string) ($s[$k] ?? '')) ? $s[$k] : $d;
$n = fn ($k, $d) => (int) (($s[$k] ?? null) ?? $d);
$fit = ($s['fit'] ?? '') === 'cover' ? 'cover' : 'contain';
$hero = preg_replace('/["\\\\<>\r\n]/', '', (string) (($s['hero'] ?? '') ?: 'Pakistan mein khareedo aur becho'));
@endphp
<style>
html{font-size:{{ $n('font', 16) }}px}
body{background:{{ $col('page_bg', '#f4f7f6') }}!important}
main,header>div{max-width:{{ $n('wide', 1200) }}px!important}
.ad-grid>a,.home-side{background:{{ $col('card_bg', '#ffffff') }}!important;border-radius:{{ $n('radius', 14) }}px!important}
.ad-grid>a{transition:transform .15s,box-shadow .15s}
.ad-grid>a:hover{transform:translateY(-3px);box-shadow:0 14px 30px rgba(0,30,20,.16)!important}
.ad-grid>a>div:first-child{background:#eef2f1;border-bottom:1px solid #e3e9e7}
.ad-grid img,.ad-detail .grid img,.home-banner{object-fit:{{ $fit }}!important}
.ad-grid .text-lg{color:{{ $col('price_color', '#0b3d2e') }}!important;font-size:1.25rem}
header nav a.bg-emerald-700,main form[method=GET] button{background:{{ $col('accent', '#ffce32') }}!important}
main form[method=GET]::before{content:"{!! $hero !!}"}
.home-side{box-shadow:0 6px 18px rgba(0,30,20,.07);position:sticky;top:90px;max-height:calc(100vh - 110px);overflow-y:auto}
footer>div{grid-template-columns:repeat(4,minmax(0,1fr))!important}
@media(max-width:800px){footer>div{grid-template-columns:repeat(2,minmax(0,1fr))!important}}
</style>