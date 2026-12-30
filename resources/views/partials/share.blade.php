@php $u = url('/ads/'.$ad->slug); $t = $ad->title.' - Rs '.number_format($ad->price); $b = 'color:#fff;padding:10px 14px;border-radius:8px;font-weight:700;background:'; @endphp
<div class="rounded-xl border bg-white p-4 mt-4">
<b class="block mb-2">Yeh ad share karein</b>
<div style="display:flex;flex-wrap:wrap;gap:8px">
<a href="https://wa.me/?text={{ rawurlencode($t.' '.$u) }}" target="_blank" rel="noopener" style="{{ $b }}#128c4a">WhatsApp</a>
<a href="https://www.facebook.com/sharer/sharer.php?u={{ rawurlencode($u) }}" target="_blank" rel="noopener" style="{{ $b }}#1877f2">Facebook</a>
<a href="https://twitter.com/intent/tweet?text={{ rawurlencode($t) }}&url={{ rawurlencode($u) }}" target="_blank" rel="noopener" style="{{ $b }}#000">X (Twitter)</a>
<button type="button" data-link="{{ $u }}" data-title="{{ $t }}" onclick="jdInsta(this)" style="{{ $b }}#c13584">Instagram</button>
<button type="button" data-link="{{ $u }}" onclick="navigator.clipboard.writeText(this.dataset.link).then(()=>this.textContent='Copy ho gaya')" style="border:1px solid #064e3b;padding:10px 14px;border-radius:8px;font-weight:700">Link copy</button>
</div>
</div>
<script>
function jdInsta(el){
 if(navigator.share){navigator.share({title:el.dataset.title,url:el.dataset.link}).catch(()=>{});return;}
 navigator.clipboard.writeText(el.dataset.link).then(()=>{el.textContent='Link copy ho gaya, Instagram mein paste karein';window.open('https://www.instagram.com/','_blank');});
}
</script>
