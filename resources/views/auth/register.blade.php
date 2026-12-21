@extends("layouts.app")
@section("title", "Register — sjbazar")
@section("content")
<form method="POST" action="{{ route("register") }}" class="max-w-md mx-auto bg-white border rounded-lg p-6 space-y-4">
@csrf
<h1 class="text-xl font-bold">Create Seller Account</h1>
<input type="text" name="name" value="{{ old("name") }}" placeholder="Full Name" required class="w-full border rounded px-3 py-2">
<input type="email" name="email" value="{{ old("email") }}" placeholder="Email" required class="w-full border rounded px-3 py-2">
<input type="password" name="password" placeholder="Password (min 8 chars)" required class="w-full border rounded px-3 py-2">
<input type="password" name="password_confirmation" placeholder="Confirm Password" required class="w-full border rounded px-3 py-2">
<button class="w-full bg-emerald-700 text-white rounded py-2 font-medium">Register</button>
</form>
@endsection
