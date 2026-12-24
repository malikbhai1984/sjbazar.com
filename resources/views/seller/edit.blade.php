@extends("layouts.app")
@section("title", "Edit Ad — janaydey.com")
@section("content")
<form method="POST" action="{{ route("seller.update", $ad) }}" enctype="multipart/form-data" class="max-w-2xl mx-auto bg-white border rounded-lg p-6 space-y-4">
@csrf
@include('partials.gps') @method("PUT")
<h1 class="text-2xl font-bold">Edit Ad</h1>
<input type="text" name="title" value="{{ old("title", $ad->title) }}" required class="w-full border rounded px-3 py-2">
<div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
<select name="category_id" required class="border rounded px-3 py-2">
  @foreach($navCategories as $parent)
    <optgroup label="{{ $parent->name }}">
      <option value="{{ $parent->id }}" @selected(old('category_id', $ad->category_id)==$parent->id)>All in {{ $parent->name }}</option>
      @foreach($parent->children as $child)
        <option value="{{ $child->id }}" @selected(old('category_id', $ad->category_id)==$child->id)>{{ $child->name }}</option>
      @endforeach
    </optgroup>
  @endforeach
</select>
<select name="city_id" required class="border rounded px-3 py-2">@foreach($cities as $city)<option value="{{ $city->id }}" @selected(old("city_id", $ad->city_id)==$city->id)>{{ $city->name }}</option>@endforeach</select>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
<select name="area_id" class="border rounded px-3 py-2"><option value="">Select Area</option>@foreach($areas as $area)<option value="{{ $area->id }}" @selected(old("area_id", $ad->area_id)==$area->id)>{{ $area->name }}</option>@endforeach</select>
<select name="condition" required class="border rounded px-3 py-2"><option value="used" @selected(old("condition", $ad->condition)==="used")>Used</option><option value="new" @selected(old("condition", $ad->condition)==="new")>New</option></select>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
<input type="number" name="price" value="{{ old("price", $ad->price) }}" placeholder="Price in PKR" class="border rounded px-3 py-2">
<input type="text" name="contact_phone" value="{{ old("contact_phone", $ad->contact_phone) }}" required class="border rounded px-3 py-2">
</div>
@include("partials.category-fields")
<textarea name="description" rows="5" required class="w-full border rounded px-3 py-2">{{ old("description", $ad->description) }}</textarea>
<div><label class="block text-sm font-medium mb-1">Add Photos</label><input type="file" name="images[]" accept="image/*" multiple class="w-full border rounded px-3 py-2"></div>
<button class="bg-emerald-700 text-white px-6 py-2.5 rounded font-medium">Save Changes</button>
</form>
@endsection
