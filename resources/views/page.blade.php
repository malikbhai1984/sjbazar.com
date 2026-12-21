@extends('layouts.app')
@section('title', $title)
@section('content')
<div class="bg-white border rounded-lg p-6"><h1 class="text-2xl font-bold mb-3">{{ $title }}</h1><p>{{ $body }}</p></div>
@endsection