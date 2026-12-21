<footer class="bg-white border-t mt-10"><div class="max-w-7xl mx-auto px-4 py-6 text-sm" style="display:flex;flex-wrap:wrap;gap:40px">
  <div><b>Popular Categories</b>@foreach($navCategories->take(6) as $c)<a class="block" href="{{ route('category', $c->slug) }}">{{ $c->name }}</a>@endforeach</div>
  <div><b>sjbazar</b><a class="block" href="{{ route('about') }}">About Us</a><a class="block" href="{{ route('contact') }}">Contact Us</a><a class="block" href="{{ route('terms') }}">Terms of Use</a><a class="block" href="{{ route('privacy') }}">Privacy Policy</a></div>
  <div class="text-slate-500">© {{ date('Y') }} sjbazar</div>
</div></footer>