<div class="side-bg" onclick="document.body.classList.remove('side-open')"></div>
<aside class="side" aria-label="Categories">
  <div class="side-top"><b>Categories</b><button type="button" onclick="document.body.classList.remove('side-open')" aria-label="Band karen">&times;</button></div>
  @foreach($navCategories as $c)
    @if($c->children->count())
      <details><summary>{{ $c->name }}</summary>
        <a href="{{ route('category', $c->slug) }}">Sab {{ $c->name }}</a>
        @foreach($c->children as $ch)<a href="{{ route('category', $ch->slug) }}">{{ $ch->name }}</a>@endforeach
      </details>
    @else
      <a class="side-one" href="{{ route('category', $c->slug) }}">{{ $c->name }}</a>
    @endif
  @endforeach
</aside>