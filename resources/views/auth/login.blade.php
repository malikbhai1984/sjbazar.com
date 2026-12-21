@extends("layouts.app")
@section("title", "Login — sjbazar")
@section("content")
<form method="POST" action="{{ route("login") }}" class="max-w-md mx-auto bg-white border rounded-lg p-6 space-y-4">
@csrf
<h1 class="text-xl font-bold">Seller Login</h1>
<input type="email" name="email" value="{{ old("email") }}" placeholder="Email" required class="w-full border rounded px-3 py-2">
<input type="password" name="password" placeholder="Password" required class="w-full border rounded px-3 py-2">
<label class="flex items-center gap-2 text-sm"><input type="checkbox" name="remember"> Remember me</label>
<button class="w-full bg-emerald-700 text-white rounded py-2 font-medium">Login</button>
</form>
@endsection
