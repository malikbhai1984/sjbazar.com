@php $u = url('/ads/'.$ad->slug); $t = $ad->title.' - Rs '.number_format($ad->price).' '.$u; @endphp
<div class="rounded-xl border bg-white p-4 mt-4">
<b class="block mb-2">Yeh ad share karein</b>
<div style="display:flex;flex-wrap:wrap;gap:8px">
<a href="https://wa.me/?text={{ rawurlencode($t) }}" target="_blank" rel="noopener" style="background:#25d366;color:#fff;padding:10px 16px;border-radius:8px;font-weight:700">WhatsApp</a>
<a href="https://www.facebook.com/sharer/sharer.php?u={{ rawurlencode($u) }}" target="_blank" rel="noopener" style="background:#1877f2;color:#fff;padding:10px 16px;border-radius:8px;font-weight:700">Facebook</a>
<button type="button" data-link="{{ $u }}" onclick="navigator.clipboard.writeText(this.dataset.link).then(()=>this.textContent='Copy ho gaya')" style="border:1px solid #064e3b;padding:10px 16px;border-radius:8px;font-weight:700">Link copy</button>
</div>
</div>
