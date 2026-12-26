<div id="pv"></div>
<div id="gd" style="position:fixed;left:0;right:0;bottom:0;z-index:50;background:#064e3b;color:#fff;padding:12px 16px;font-weight:700;text-align:center;cursor:pointer"></div>
<style>#pv{display:grid;grid-template-columns:repeat(3,1fr);gap:8px}#pv img{width:100%;height:100px;object-fit:cover;border-radius:8px}#pv button{width:100%;padding:6px 0!important;font-size:13px;border:1px solid #cbd5e1}body{padding-bottom:70px}</style>
<script>
document.addEventListener('DOMContentLoaded',()=>{
const inp=document.querySelector('input[name="images[]"]'), form=inp.form, pv=document.getElementById('pv'), gd=document.getElementById('gd');
const one=document.createElement('input'); one.type='file'; one.accept='image/*';
let files=[], at=0;
pv.style.display="";gd.style.display="";inp.closest("div").append(pv);document.body.append(gd);
const sync=()=>{const d=new DataTransfer();files.forEach(f=>d.items.add(f));inp.files=d.files;draw();guide();};
const btn=(t,fn)=>{const b=document.createElement('button');b.type='button';b.textContent=t;b.onclick=fn;return b;};
const draw=()=>{pv.innerHTML='';files.forEach((f,i)=>{const c=document.createElement('div'),m=document.createElement('img');m.src=URL.createObjectURL(f);c.append(m,btn('Badlein',()=>{at=i;one.click();}),btn('Hatayein',()=>{files.splice(i,1);sync();}));pv.append(c);});};
inp.onchange=()=>{files=files.concat([...inp.files]).slice(0,50);sync();};
one.onchange=()=>{if(one.files[0]){files[at]=one.files[0];one.value='';sync();}};
let target=null;
const name=e=>({title:'Ad ka title likhein',city_id:'City chunein',price:'Price likhein',contact_phone:'Phone number likhein',description:'Description likhein'}[e.name]||'Yeh khana bharein');
const guide=()=>{
const ps=document.getElementById('ps');
if(ps&&!ps.hidden){target=ps;gd.textContent=ps.textContent.includes('Wapas')?'Step 2/3: Sub category chunein':'Step 1/3: Category chunein';return;}
const empty=[...form.querySelectorAll('[required]')].find(e=>!e.value.trim());
if(!files.length){target=inp;gd.textContent='Step 3/3: Photos lagayein 👇';}
else if(empty){target=empty;gd.textContent='Ab '+name(empty)+' 👇';}
else{target=form.querySelector('button:not([type=button]):last-of-type')||form.lastElementChild;gd.textContent='Sab tayyar hai! Submit Ad dabayein 👇';}
};
gd.onclick=()=>{target.scrollIntoView({behavior:'smooth',block:'center'});};
['input','change','click'].forEach(ev=>document.addEventListener(ev,()=>setTimeout(guide,50)));
setTimeout(guide,100);
});
</script>
