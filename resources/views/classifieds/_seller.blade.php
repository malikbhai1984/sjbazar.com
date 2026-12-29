@php
  $wa = preg_replace('/[^0-9]/', '', (string) $ad->contact_phone);
  if (str_starts_with($wa, '0')) $wa = '92'.substr($wa, 1);
@endphp
  <aside style="flex:1 1 280px;position:sticky;top:12px" class="space-y-3">
    <div class="rounded-xl border bg-white p-5">
      <div class="text-xs text-slate-500">Posted by</div>
      <div class="text-lg font-bold">{{ $ad->user?->name ?? 'Seller' }}</div>
      <div class="mt-1 text-sm text-slate-500">Member since {{ $ad->user?->created_at?->format('Y') }} · <a href="{{ route('seller.profile', $ad->user_id) }}" class="font-bold text-emerald-700 underline">Active ads {{ $sellerAds }}, sab dekhen</a></div>
      @if($ad->contact_phone)
      <button type="button" data-p="{{ base64_encode(preg_replace('/[^0-9+]/', '', $ad->contact_phone)) }}" onclick="const n=atob(this.dataset.p),a=document.createElement('a');a.href='tel:'+n;a.textContent=n;a.className=this.dataset.c;this.replaceWith(a)" data-c="mt-4 block w-full rounded-lg border-2 border-emerald-700 py-3 text-center font-bold text-emerald-700" class="mt-4 w-full rounded-lg bg-emerald-700 py-3 font-semibold text-white">Show phone number</button>
      <button type="button" data-p="{{ base64_encode($wa) }}" data-t="{{ rawurlencode('Hi, main ne janaydey.com par aap ki ad dekhi: '.$ad->title) }}" onclick="window.open('https://wa.me/'+atob(this.dataset.p)+'?text='+this.dataset.t,'_blank','noopener')" class="mt-2 block w-full rounded-lg bg-green-600 py-3 text-center font-semibold text-white">Chat (WhatsApp)</button>
      @endif
      @auth<form method="POST" action="{{ route('ads.favorite', $ad) }}" class="mt-2">@csrf<button class="w-full rounded-lg border py-2.5 text-sm font-medium">Save Ad</button></form>
      @else<a href="{{ route('login') }}" class="mt-2 block w-full rounded-lg border py-2.5 text-center text-sm font-medium">Login karke Save karen</a>@endauth
    </div>
  </aside>
{{-- END --}}

@include('partials.share')
