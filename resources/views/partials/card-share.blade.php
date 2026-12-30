<style>
.ox-r>.ox-w{flex:0 0 calc(25% - 9px);min-width:0;display:flex;flex-direction:column}.ox-w>.ox-c{flex:1 0 auto;width:100%}
.jd-s{display:flex;flex-wrap:wrap;justify-content:center;gap:4px;padding:6px 2px}
.jd-s button{width:30px;height:30px;border-radius:50%;color:#fff;font-weight:800;font-size:11px;flex:none}
@media(max-width:640px){.ox-r>.ox-w{flex-basis:46%}}
</style>
<script>
document.addEventListener('DOMContentLoaded',()=>{
const nets=[['WA','#128c4a','WhatsApp',u=>'https://wa.me/?text='+u],['f','#1877f2','Facebook',u=>'https://www.facebook.com/sharer/sharer.php?u='+u],['X','#000','Twitter',u=>'https://twitter.com/intent/tweet?url='+u],['IG','#c13584','Instagram'],['🔗','#64748b','Link copy']];
const row=link=>{const d=document.createElement('div');d.className='jd-s';d.innerHTML='<small style="width:100%;text-align:center;font-weight:700;color:#475569">Share with:</small>';
 nets.forEach(([t,c,name,make])=>{const b=document.createElement('button');b.type='button';b.textContent=t;b.title=name;b.setAttribute('aria-label',name);b.style.background=c;
  b.onclick=()=>{
   if(make){window.open(make(encodeURIComponent(link)),'_blank');return;}
   if(name==='Instagram'&&navigator.share){navigator.share({url:link}).catch(()=>{});return;}
   navigator.clipboard.writeText(link).then(()=>{b.textContent='✓';if(name==='Instagram')window.open('https://www.instagram.com/','_blank');});
  };d.append(b);});
 return d;};
document.querySelectorAll('a.ox-c, .cx-ad, .ad-grid > *').forEach(card=>{
 const a=card.matches('a[href*="/ads/"]')?card:card.querySelector('a[href*="/ads/"]');
 if(!a)return;
 if(card.matches('.cx-ad')){card.querySelector('.info').append(row(a.href));return;}
 if(card.tagName==='A'){const w=document.createElement('div');w.className=card.classList.contains('ox-c')?'ox-w':'';card.before(w);w.append(card,row(a.href));return;}
 card.append(row(a.href));
});
});
</script>
