@extends('layouts.app')
@section('title', 'janaydey.com — Buy & Sell in Pakistan')
@section('content')
@php $home = \App\Support\Home::get(); @endphp
<style>.ad-grid{grid-template-columns:repeat({{ (int) $home['mobile'] }},minmax(0,1fr))!important}@media(min-width:1024px){.ad-grid{grid-template-columns:repeat({{ (int) $home['ads'] }},minmax(0,1fr))!important}}</style>
<style>.home-banner{height:{{ (int) $home['banner_h'] }}px}.cat-grid .w-14{width:{{ (int) $home['icon'] }}px;height:{{ (int) $home['icon'] }}px}.cat-grid .w-11{width:80%;height:80%}.ad-grid .h-44{height:{{ (int) $home['ad_h'] }}px}@media(min-width:640px) and (max-width:1023px){.ad-grid{grid-template-columns:repeat(2,minmax(0,1fr))!important}}@media(max-width:1023px){.home-sec{width:100%!important}}</style>
@php $side = collect($home['sections'])->firstWhere('key', 'categories')['show'] ?? true; @endphp
@include('partials.strip')
<div class="hero-brand-wrap" style="max-width:820px;margin:0 auto;text-align:center;padding:24px;border-radius:28px;background:linear-gradient(135deg,rgba(6,78,59,0.94),rgba(15,118,110,0.88));border:1px solid rgba(251,191,36,0.45);box-shadow:0 22px 54px rgba(0,0,0,0.34),inset 0 1px 0 rgba(255,255,255,0.14)"><div style="display:inline-flex;align-items:center;gap:8px;padding:6px 16px;border-radius:999px;background:rgba(251,191,36,0.15);border:1px solid rgba(251,191,36,0.45);color:#fde68a;font-size:13px;font-weight:800;letter-spacing:0.14em;margin-bottom:14px"><span style="width:8px;height:8px;border-radius:50%;background:#34d399;box-shadow:0 0 10px #34d399"></span>janaydey.com</div><h1 class="hero-main" style="margin:0;display:flex;flex-wrap:wrap;justify-content:center;gap:12px;line-height:1.15">@php $hl = preg_split("/\r\n|\r|\n/", trim(str_replace("Shop Worldwide", "Discover", ($home['hero_main'] ?? "") ?: "Buy Anything\nSell Anything\nDiscover"))); $themes = [["bg":"linear-gradient(135deg,#047857,#10b981)","fg":"#ecfdf5","glow":"rgba(16,185,129,0.35)"],["bg":"linear-gradient(135deg,#b45309,#f59e0b)","fg":"#fffbeb","glow":"rgba(245,158,11,0.35)"],["bg":"linear-gradient(135deg,#0369a1,#38bdf8)","fg":"#f0f9ff","glow":"rgba(56,189,248,0.35)"]]; @endphp @foreach($hl as $i => $line)@php $t = $themes[$i % 3]; @endphp<span style="display:inline-flex;align-items:center;padding:11px 20px;border-radius:18px;background:{{ $t['bg'] }};color:{{ $t['fg'] }};font-size:clamp(21px,3.2vw,34px);font-weight:800;box-shadow:0 12px 26px {{ $t['glow'] }};border:1px solid rgba(255,255,255,0.22)">{{ $line }}</span>@endforeach</h1></div>
  </a>
@empty
  <p class="text-slate-500 col-span-full">Koi active ad nahi mila. Admin panel se pehla ad active karein.</p>
@endforelse
</div>

<div class="mt-6">{{ $ads->links() }}</div>
</div>
@endif
</div>
@endforeach
</div>
</div>
@endsection
