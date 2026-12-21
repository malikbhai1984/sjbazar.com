<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>@yield("title", "sjbazar — Pakistan Classifieds")</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-900">
<header class="bg-white border-b">
<div class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between gap-3">
<a href="{{ route("home") }}" class="text-xl font-bold text-emerald-700">sjbazar</a>
<nav class="flex items-center gap-3 text-sm">
@auth
<a href="{{ route("seller.ads") }}" class="text-slate-700 hover:text-emerald-700">My Ads</a>
@auth<a href="{{ route('seller.create') }}" class="bg-emerald-700 text-white px-3 py-1.5 rounded font-medium">Post Ad</a>@endauth
<form method="POST" action="{{ route("logout") }}" class="inline">@csrf<button class="text-slate-500 hover:text-slate-900">Logout</button></form>
@else
<a href="{{ route("login") }}" class="text-slate-700 hover:text-emerald-700" onclick="openOlxAuthModal();return false;">Login</a>
<a href="{{ route("register") }}" class="text-slate-700 hover:text-emerald-700">Register</a>
@guest<a href="{{ route('seller.create') }}" class="bg-emerald-700 text-white px-3 py-1.5 rounded font-medium">Post Ad</a>@endguest
@auth<a href="{{ route('seller.create') }}" class="bg-emerald-700 text-white px-3 py-1.5 rounded font-medium">Post Ad</a>@endauth
@endauth

</nav>
</div>
</header>
@include('partials.olx-category-bar')

        <main class="max-w-6xl mx-auto px-4 py-6">
@if(session("status"))<div class="mb-4 p-3 rounded bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">{{ session("status") }}</div>@endif
@if($errors->any())<div class="mb-4 p-3 rounded bg-red-50 border border-red-200 text-red-700 text-sm"><ul class="list-disc pl-5">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
@yield("content")
</main>
@include('partials.olx-auth-modal')
</body>
</html>
