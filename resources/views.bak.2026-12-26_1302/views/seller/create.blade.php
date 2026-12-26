@extends("layouts.app")
@section("title", "Post an Ad — janaydey.com")
@section("content")
<form method="POST" action="{{ route("seller.store") }}" enctype="multipart/form-data" class="max-w-2xl mx-auto bg-white border rounded-lg p-6 space-y-4">
@csrf
@include('partials.gps')@include('partials.post-steps')@include('partials.post-help')
<h1 class="text-2xl font-bold">Post an Ad</h1>
<input type="text" name="title" value="{{ old("title") }}" placeholder="Ad Title (e.g. iPhone 15 Pro 256GB)" required class="w-full border rounded px-3 py-2">
<div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
<select name="category_id" class="border rounded px-3 py-2">
  <option value="">Select Category</option>
  @foreach($navCategories as $parent)
    <optgroup label="{{ $parent->name }}">
      <option value="{{ $parent->id }}" @selected(old('category_id')==$parent->id)>All in {{ $parent->name }}</option>
      @foreach($parent->children as $child)
        <option value="{{ $child->id }}" @selected(old('category_id')==$child->id)>{{ $child->name }}</option>
      @endforeach
    </optgroup>
  @endforeach
</select>
<details class="sm:col-span-2 rounded border bg-slate-50 p-3 text-sm">
  <summary class="cursor-pointer font-medium text-emerald-700">Apni category nahi mili? Nayi category ya sub category banayen</summary>
  <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-2">
    <select name="new_parent" class="border rounded px-3 py-2"><option value="">Nayi main category</option>@foreach($navCategories as $p)<option value="{{ $p->id }}" @selected(old('new_parent')==$p->id)>{{ $p->name }} ke andar sub category</option>@endforeach</select>
    <input type="text" name="new_category" value="{{ old('new_category') }}" maxlength="60" placeholder="Nayi category ka naam" class="border rounded px-3 py-2">
  </div>
</details>
<select id="city_id" name="city_id" required class="border rounded px-3 py-2"><option value="">Select City</option>@foreach($cities as $city)<option value="{{ $city->id }}" @selected(old("city_id")==$city->id)>{{ $city->name }}</option>@endforeach</select>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
<select id="area_id" name="area_id" class="border rounded px-3 py-2"><option value="">Select Area (Optional)</option>@foreach($areas as $area)<option value="{{ $area->id }}" data-city="{{ $area->city_id }}" @selected(old("area_id")==$area->id)>{{ $area->name }}</option>@endforeach</select>
<select name="condition" required class="border rounded px-3 py-2"><option value="used" @selected(old("condition")==="used")>Used</option><option value="new" @selected(old("condition")==="new")>New</option></select>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
<input type="number" name="price" value="{{ old("price") }}" placeholder="Price in PKR" class="border rounded px-3 py-2">
<input type="text" name="contact_phone" value="{{ old("contact_phone") }}" placeholder="Phone / WhatsApp (03xx-xxxxxxx)" required class="border rounded px-3 py-2">
</div>
<label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_negotiable" value="1" @checked(old("is_negotiable", true))> Price negotiable</label>
@include("partials.category-fields")
<textarea name="description" rows="5" placeholder="Describe condition, specs, location..." required class="w-full border rounded px-3 py-2">{{ old("description") }}</textarea>
<div><label class="block text-sm font-medium mb-1">Photos (50 tak)</label><input type="file" name="images[]" accept="image/*" multiple class="w-full border rounded px-3 py-2"></div>
<button class="bg-emerald-700 text-white px-6 py-2.5 rounded font-medium">Submit Ad</button>
</form>
<script>const c=document.getElementById('city_id'),a=document.getElementById('area_id');function syncAreas(){const v=c.value;[...a.options].forEach(o=>{if(!o.value)return;o.hidden=v&&o.dataset.city!==v;});}c.addEventListener('change',()=>{a.value='';syncAreas();});syncAreas();</script>
@endsection
