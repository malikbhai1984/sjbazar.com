<div id="ps" class="rounded-lg border bg-white" hidden></div>
<div id="pc" class="flex justify-between rounded border bg-slate-50 p-3 text-sm" hidden><b id="pn"></b><button type="button" id="pb" class="font-bold text-emerald-700 underline">Change</button></div>
<style>#ps button{display:flex;justify-content:space-between;width:100%;padding:14px 16px;border-bottom:1px solid #e2e8f0;text-align:left;font-weight:600}</style>
<script>
document.addEventListener('DOMContentLoaded',()=>{
const $=id=>document.getElementById(id), sel=document.querySelector('select[name=category_id]'), form=sel.form, box=$('ps');
const rest=()=>[...form.children].filter(e=>!['ps','pc','SCRIPT','STYLE'].includes(e.id||e.tagName)&&e.tagName!=='H1'&&e.type!=='hidden');
const show=on=>{rest().forEach(e=>e.style.display=on?'':'none');box.hidden=on;$('pc').hidden=!on;};
const row=(text,fn)=>{const b=document.createElement('button');b.type='button';b.textContent=text;b.onclick=fn;box.append(b);};
const head=t=>{box.innerHTML='';const h=document.createElement('div');h.className='p-4 text-lg font-bold';h.textContent=t;box.append(h);};
const pick=(value,label)=>{sel.value=value;sel.dispatchEvent(new Event('change'));$('pn').textContent=label;show(true);sel.style.display='none';};
const groups=[...sel.querySelectorAll('optgroup')];
const main=()=>{show(false);head('Category chunein');groups.forEach(g=>row(g.label+' ›',()=>sub(g)));row('Apni category nahi mili? Nayi banayen',()=>{pick('','Nayi category');const d=form.querySelector('details');if(d)d.open=true;});};
const sub=g=>{head(g.label);row('‹ Wapas',main);const o=[...g.children];(o.length>1?o.slice(1):o).forEach(x=>row(x.textContent.trim(),()=>pick(x.value,g.label+' › '+x.textContent.trim().replace('All in ',''))));};
$('pb').onclick=main;
const cur=sel.selectedOptions[0];
cur&&cur.value?pick(cur.value,cur.parentElement.label+' › '+cur.textContent.trim()):main();
});
</script>
<style>section:has(.cat-grid),footer,#pc[hidden]{display:none!important}</style>
<script>
document.addEventListener('DOMContentLoaded',()=>{
const ps=document.getElementById('ps'), pc=document.getElementById('pc'), form=ps.closest('form'), h=form.querySelector('h1');
form.prepend(...[h,pc,ps].filter(Boolean));
document.addEventListener('click',e=>{if(e.target.closest('#ps button, #pb'))setTimeout(()=>window.scrollTo(0,0),80);},true);
});
</script>
