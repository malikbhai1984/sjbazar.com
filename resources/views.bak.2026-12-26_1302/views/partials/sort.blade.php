<form action="{{ url()->current() }}" style="display:flex;justify-content:flex-end;align-items:center;gap:8px;margin-bottom:12px">
  @foreach(request()->except(['sort', 'page']) as $k => $v)@if(is_string($v))<input type="hidden" name="{{ $k }}" value="{{ $v }}">@endif @endforeach
  <label for="sort-by" class="text-sm font-bold">Sort by</label>
  <select id="sort-by" name="sort" onchange="this.form.submit()" class="rounded-lg border bg-white px-3 py-2 text-sm">
    @foreach(\App\Support\Sort::OPTIONS as $value => $label)<option value="{{ $value }}" @selected(request('sort', '') === $value)>{{ $label }}</option>@endforeach
  </select>
</form>