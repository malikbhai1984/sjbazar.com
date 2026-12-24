@extends('layouts.app')
@section('title', 'Register — janaydey.com')
@section('content')
<div class="mx-auto max-w-md my-6 overflow-hidden rounded-2xl bg-white shadow-xl ring-1 ring-slate-200">
  <div class="bg-gradient-to-br from-emerald-800 to-emerald-600 px-8 py-6 text-center text-white">
    <h1 class="text-2xl font-bold">Account banayen</h1>
    <p class="text-sm text-emerald-100">Khareedo aur becho, asani se</p>
  </div>
  <div class="space-y-4 p-8">
    @if($errors->any())<div class="rounded-lg bg-red-50 p-3 text-sm text-red-700">{{ $errors->first() }}</div>@endif
    <form method="POST" action="{{ route('register') }}" class="space-y-4">
      @csrf
      <label class="block text-sm font-medium text-slate-700">Naam<input type="text" name="name" value="{{ old('name') }}" required class="mt-1 w-full rounded-lg border border-slate-300 px-4 py-2.5 focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-200"></label>
      <label class="block text-sm font-medium text-slate-700">Email<input type="email" name="email" value="{{ old('email') }}" required class="mt-1 w-full rounded-lg border border-slate-300 px-4 py-2.5 focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-200"></label>
      <label class="block text-sm font-medium text-slate-700">Password (kam az kam 8)<input type="password" name="password" required class="mt-1 w-full rounded-lg border border-slate-300 px-4 py-2.5 focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-200"></label>
      <label class="block text-sm font-medium text-slate-700">Password dobara<input type="password" name="password_confirmation" required class="mt-1 w-full rounded-lg border border-slate-300 px-4 py-2.5 focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-200"></label>

      <button class="w-full rounded-lg bg-emerald-700 py-3 font-semibold text-white hover:bg-emerald-800">Account banayen</button>
    </form>
    @if(Route::has('social.redirect'))
    <div class="grid grid-cols-2 gap-3">
      <a href="{{ route('social.redirect', 'google') }}" class="rounded-lg border py-2.5 text-center text-sm font-semibold hover:bg-slate-50">Google</a>
      <a href="{{ route('social.redirect', 'facebook') }}" class="rounded-lg border py-2.5 text-center text-sm font-semibold hover:bg-slate-50">Facebook</a>
    </div>
    @endif
    <p class="text-center text-sm text-slate-600">Pehle se account hai? <a class="font-semibold text-emerald-700" href="{{ route('login') }}">Login karen</a></p>
  </div>
</div>
@endsection