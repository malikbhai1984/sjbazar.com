@foreach($fields as $f)
@php $apply = \App\Models\Category::where('id', $f->category_id)->orWhere('parent_id', $f->category_id)->pluck('id')->implode(','); @endphp
<div data-cats="{{ $apply }}" data-own="{{ $f->category_id }}" data-key="{{ preg_replace('/\([^)]*\)|[^a-z0-9]/', '', strtolower($f->name)) }}" hidden>
  <label class="block text-xs font-medium text-slate-600 mb-1">{{ $f->name }}</label>
  @php $value = old('category_values.'.$f->name, data_get(isset($ad) ? $ad->category_values : [], $f->name)); @endphp
  @if($f->type === 'select' && $f->options)
    <select name="category_values[{{ $f->name }}]" class="w-full border rounded px-3 py-2" @required($f->is_required) disabled>
      <option value="">Select</option>
      @foreach($f->options as $option)
        <option value="{{ $option }}" @selected($value == $option)>{{ $option }}</option>
      @endforeach
    </select>
  @else
    <input type="{{ $f->type === 'number' ? 'number' : 'text' }}" name="category_values[{{ $f->name }}]" value="{{ $value }}" class="w-full border rounded px-3 py-2" @required($f->is_required) disabled>
  @endif
</div>
@endforeach
<script>
document.addEventListener('DOMContentLoaded', () => {
  const category = document.querySelector('select[name="category_id"]');
  const sync = () => {
    const used = new Set();
    const own = box => box.dataset.own === category.value ? 0 : 1;
    [...document.querySelectorAll('[data-cats]')].sort((a, b) => own(a) - own(b)).forEach(box => {
      const show = box.dataset.cats.split(',').includes(category.value) && !used.has(box.dataset.key);
      if (show) used.add(box.dataset.key);
      box.hidden = !show;
      box.querySelectorAll('input, select').forEach(el => el.disabled = !show);
    });
  };
  category.addEventListener('change', sync);
  sync();
});
</script>