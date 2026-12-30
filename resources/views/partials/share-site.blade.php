@php $u = url('/'); $t = 'janaydey.com - Muft ad lagayein, khareedein aur bechein'; $b = 'color:#fff;padding:9px 14px;border-radius:8px;font-weight:700;background:'; @endphp
<div style="text-align:center;margin:0 0 18px">
<b style="display:block;margin-bottom:8px">janaydey.com apne doston ko bhejein</b>
<div style="display:flex;flex-wrap:wrap;gap:8px;justify-content:center">
<a href="https://wa.me/?text={{ rawurlencode($t.' '.$u) }}" target="_blank" rel="noopener" style="{{ $b }}#128c4a">WhatsApp</a>
<a href="https://www.facebook.com/sharer/sharer.php?u={{ rawurlencode($u) }}" target="_blank" rel="noopener" style="{{ $b }}#1877f2">Facebook</a>
<a href="https://twitter.com/intent/tweet?text={{ rawurlencode($t) }}&url={{ rawurlencode($u) }}" target="_blank" rel="noopener" style="{{ $b }}#000">X (Twitter)</a>
<button type="button" onclick="navigator.share ? navigator.share({url:'{{ $u }}'}).catch(()=>{}) : navigator.clipboard.writeText('{{ $u }}').then(()=>window.open('https://www.instagram.com/','_blank'))" style="{{ $b }}#c13584">Instagram</button>
<button type="button" onclick="navigator.clipboard.writeText('{{ $u }}').then(()=>this.textContent='Copy ho gaya')" style="border:1px solid #064e3b;padding:9px 14px;border-radius:8px;font-weight:700">Link copy</button>
</div>
</div>
