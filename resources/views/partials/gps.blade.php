<input type="hidden" name="lat" id="lat" value="{{ old('lat') }}"><input type="hidden" name="lng" id="lng" value="{{ old('lng') }}">
<div>
<button type="button" id="gps-b" class="border px-4 py-2 rounded">&#128205; Meri location lagayen</button>
<input type="text" name="area_name" id="area-name" maxlength="60" value="{{ old('area_name') }}" placeholder="Area / Mohalla (khud bhi likh sakte hain)" class="w-full border rounded p-2 mt-2">
<span id="gps-s" class="text-sm text-slate-600">Cheez wali jagah par ho to button dabayein.</span> <small class="text-slate-400">&copy; OpenStreetMap</small>
</div>
<script>
document.addEventListener('DOMContentLoaded',()=>{
const $=id=>document.getElementById(id), s=$('gps-s');
const get=()=>{
 if(!navigator.geolocation){s.textContent='Is browser mein location nahi hai';return;}
 s.textContent='Location li ja rahi hai...';
 navigator.geolocation.getCurrentPosition(async p=>{
  $('lat').value=p.coords.latitude;$('lng').value=p.coords.longitude;
  try{
   const r=await fetch('https://nominatim.openstreetmap.org/reverse?format=jsonv2&zoom=16&accept-language=en&lat='+p.coords.latitude.toFixed(4)+'&lon='+p.coords.longitude.toFixed(4));
   const a=(await r.json()).address||{};
   const area=a.neighbourhood||a.suburb||a.quarter||a.residential||a.village||a.road||'';
   if(area)$('area-name').value=area;
   const sel=document.querySelector('select[name=city_id]');
   const names=[a.city,a.town,a.county,a.district,a.state_district].filter(Boolean).map(x=>x.toLowerCase());
   const o=sel&&[...sel.options].find(o=>o.value&&names.some(n=>n.startsWith(o.textContent.trim().toLowerCase())));
   if(o){sel.value=o.value;sel.dispatchEvent(new Event('change',{bubbles:true}));}
   s.textContent='Location lag gayi: '+[area,o?o.textContent.trim():''].filter(Boolean).join(', ')+'. Ghalat ho to theek kar lein.';
  }catch(e){s.textContent='Location lag gayi. Area khud likh lein.';}
 },()=>s.textContent='Location nahi mili. Ijazat dein ya area khud likhein.',{enableHighAccuracy:true,timeout:15000});
};
$('gps-b').onclick=get;
const cat=document.querySelector('select[name=category_id]');
if(cat)cat.addEventListener('change',()=>{if(cat.value&&!$('area-name').value)get();},{once:true});
});
</script>
