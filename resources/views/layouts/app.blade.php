<!doctype html>
<html lang="en">
<head>
@if(config('services.facebook.app_id'))<meta property="fb:app_id" content="{{ config('services.facebook.app_id') }}">@endif
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>@yield("title", "janaydey.com — Pakistan Classifieds")</title>
<script src="https://cdn.tailwindcss.com"></script>
@php $b = \App\Support\Home::get()['brand']; $b = preg_match('/^#[0-9a-fA-F]{6}$/', (string) $b) ? $b : '#047857'; @endphp
<style>.bg-emerald-700,.bg-emerald-600{background-color:{{ $b }}!important}.text-emerald-700,.text-emerald-800{color:{{ $b }}!important}.border-emerald-600{border-color:{{ $b }}!important}</style>
@include('partials.theme')
@include('partials.look')
@include('partials.design')
<meta name="google-site-verification" content="0F-8YUlVjl0nCA0jzKUTtrAHvFbu5TXU2fa8BVw6E_M" />

<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-H72Q4HW5R1"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag("js", new Date());
  gtag("config", "G-H72Q4HW5R1");
@if (session("ad_posted"))
  window.dataLayer.push({event:"ad_posted",event_category:"classifieds",event_label:"seller_store",currency:"PKR",value:1});
  if (typeof gtag === "function") gtag("event", "ad_posted", {event_category:"classifieds",event_label:"seller_store",currency:"PKR",value:1});
@endif
</script>
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=AW-18658146767"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', 'AW-18658146767');
</script>
@stack("meta")
@include('partials.og')
</head>
<body class="bg-slate-50 text-slate-900">
@include('partials.header')
@unless(request()->routeIs('home'))
@include('partials.olx-category-bar')
@endunless

        <main class="max-w-6xl mx-auto px-4 py-6">
@if(session("status"))<div class="mb-4 p-3 rounded bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">{{ session("status") }}</div>@endif
@if($errors->any())<div class="mb-4 p-3 rounded bg-red-50 border border-red-200 text-red-700 text-sm"><ul class="list-disc pl-5">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
@includeWhen(request()->is('c/*', 'near-me', 'my-ads', 'saved-ads'), 'partials.sort')
@yield("content")
</main>
@include('partials.olx-auth-modal')
@include('partials.footer')
@include('partials.sidebar')
@include('partials.card-share')
</body>
</html>
