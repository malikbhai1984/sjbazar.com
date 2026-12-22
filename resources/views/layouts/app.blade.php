<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>@yield("title", "sjbazar — Pakistan Classifieds")</title>
<script src="https://cdn.tailwindcss.com"></script>
@php $b = \App\Support\Home::get()['brand']; $b = preg_match('/^#[0-9a-fA-F]{6}$/', (string) $b) ? $b : '#047857'; @endphp
<style>.bg-emerald-700,.bg-emerald-600{background-color:{{ $b }}!important}.text-emerald-700,.text-emerald-800{color:{{ $b }}!important}.border-emerald-600{border-color:{{ $b }}!important}</style>
@include('partials.theme')
@include('partials.look')
@include('partials.design')
</head>
<body class="bg-slate-50 text-slate-900">
<header class="bg-white border-b-4 border-emerald-600">
<div class="max-w-6xl mx-auto px-4 py-3 flex flex-wrap items-center justify-between gap-2">
<a href="{{ route("home") }}" class="text-xl font-bold text-emerald-700">{{ \App\Support\Home::get()['site_name'] }}</a>
@php $hm = \App\Support\Home::get(); @endphp
<div class="flex flex-wrap items-center gap-3 text-sm">
@if($hm['menu_cats'])<button type="button" onclick="document.body.classList.add('side-open')" class="font-bold">&#9776; Categories</button>@endif
@foreach($hm['menu'] as $m)@if($m['show'] ?? true)<a href="{{ \App\Support\Home::url($m['url'] ?? '') }}" class="font-medium hover:text-emerald-700">{{ $m['label'] ?? '' }}</a>@endif @endforeach
</div>
@include('partials.near-btn')
<nav class="flex flex-wrap items-center gap-2 text-sm sm:gap-3">
@auth
<a href="{{ route("seller.ads") }}" class="text-slate-700 hover:text-emerald-700">My Ads</a>
@auth<a href="{{ route('seller.create') }}" class="bg-emerald-700 text-white px-3 py-1.5 rounded font-medium">Post Ad</a>@endauth
<form method="POST" action="{{ route("logout") }}" class="inline">@csrf<button class="text-slate-500 hover:text-slate-900">Logout</button></form>
@else
<a href="{{ route("login") }}" class="text-slate-700 hover:text-emerald-700" onclick="openOlxAuthModal();return false;">Login</a>
<a href="{{ route("register") }}" class="text-slate-700 hover:text-emerald-700">Register</a>
@endauth

</nav>
</div>
</header>
@unless(request()->routeIs('home'))
@include('partials.olx-category-bar')
@endunless

        <main class="max-w-6xl mx-auto px-4 py-6">
@if(session("status"))<div class="mb-4 p-3 rounded bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">{{ session("status") }}</div>@endif
@if($errors->any())<div class="mb-4 p-3 rounded bg-red-50 border border-red-200 text-red-700 text-sm"><ul class="list-disc pl-5">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
@yield("content")
</main>
@include('partials.olx-auth-modal')
@include('partials.footer')
@include('partials.sidebar')
</body>
</html>
