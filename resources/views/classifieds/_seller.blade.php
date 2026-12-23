@php
  $wa = preg_replace('/[^0-9]/', '', (string) $ad->contact_phone);
  if (str_starts_with($wa, '0')) $wa = '92'.substr($wa, 1);
@endphp
  <aside style="flex:1 1 280px;position:sticky;top:12px" class="space-y-3">
    <div class="rounded-xl border bg-white p-5">
      <div class="text-xs text-slate-500">Posted by</div>
      <div class="text-lg font-bold">{{ $ad->user?->name ?? 'Seller' }}</div>
      <div class="mt-1 text-sm text-slate-500">Member since {{ $ad->user?->created_at?->format('Y') }} · Active ads {{ $sellerAds }}</div>
      @if($ad->contact_phone)
      <button type="button" onclick="this.hidden=true;this.nextElementSibling.hidden=false" class="mt-4 w-full rounded-lg bg-emerald-700 py-3 font-semibold text-white">Show phone number</button>
      <a hidden href="tel:{{ preg_replace('/[^0-9+]/', '', $ad->contact_phone) }}" class="mt-4 block w-full rounded-lg border-2 border-emerald-700 py-3 text-center font-bold text-emerald-700">{{ $ad->contact_phone }}</a>
      <a href="https://wa.me/{{ $wa }}?text={{ urlencode('Hi, main ne sjbazar par aap ki ad dekhi: '.$ad->title) }}" target="_blank" rel="noopener" class="mt-2 block w-full rounded-lg bg-green-600 py-3 text-center font-semibold text-white">Chat (WhatsApp)</a>
      @endif
      @auth<form method="POST" action="{{ route('ads.favorite', $ad) }}" class="mt-2">@csrf<button class="w-full rounded-lg border py-2.5 text-sm font-medium">Save Ad</button></form>
      @else<a href="{{ route('login') }}" class="mt-2 block w-full rounded-lg border py-2.5 text-center text-sm font-medium">Login karke Save karen</a>@endauth
    </div>
  </aside>
{{-- END --}}
