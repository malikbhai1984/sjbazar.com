@extends('layouts.app')
@section('title', 'Login — janaydey.com')
@section('content')
<div class="mx-auto max-w-md my-6 overflow-hidden rounded-2xl bg-white shadow-xl ring-1 ring-slate-200">
  <div class="bg-gradient-to-br from-emerald-800 to-emerald-600 px-8 py-6 text-center text-white">
    <h1 class="text-2xl font-bold">Login</h1>
    <p class="text-sm text-emerald-100">Khareedo aur becho, asani se</p>
  </div>
  <div class="space-y-4 p-8">
    @if($errors->any())<div class="rounded-lg bg-red-50 p-3 text-sm text-red-700">{{ $errors->first() }}</div>@endif
    <form method="POST" action="{{ route('login') }}" class="space-y-4">
      @csrf
      <label class="block text-sm font-medium text-slate-700">Email<input type="email" name="email" value="{{ old('email') }}" required class="mt-1 w-full rounded-lg border border-slate-300 px-4 py-2.5 focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-200"></label>
      <label class="block text-sm font-medium text-slate-700">Password<input type="password" name="password" required class="mt-1 w-full rounded-lg border border-slate-300 px-4 py-2.5 focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-200"></label>
      <div class="flex items-center justify-between text-sm"><label class="flex items-center gap-2 text-sm"><input type="checkbox" name="remember"> Remember me</label><a class="font-semibold text-emerald-700" href="{{ route('password.request') }}">Password bhool gaye?</a></div>
      <button class="w-full rounded-lg bg-emerald-700 py-3 font-semibold text-white hover:bg-emerald-800">Login</button>
    </form>
    @if(Route::has('social.redirect'))
    <div class="grid grid-cols-2 gap-3">
      <a href="{{ route('social.redirect', 'google') }}" class="rounded-lg border py-2.5 text-center text-sm font-semibold hover:bg-slate-50">Google</a>
      <a href="{{ route('social.redirect', 'facebook') }}" class="rounded-lg border py-2.5 text-center text-sm font-semibold hover:bg-slate-50">Facebook</a>
    </div>
    @endif
    <p class="text-center text-sm text-slate-600">Account nahi hai? <a class="font-semibold text-emerald-700" href="{{ route('register') }}">Register karen</a></p>
  </div>
</div>
@endsection