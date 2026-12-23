@if($ad->images->count())
@php $urls = $ad->images->map(fn ($i) => asset('storage/'.$i->path))->values(); $n = $urls->count(); @endphp
<div id="gal" class="relative select-none">
  <div class="relative flex items-center justify-center overflow-hidden rounded-xl bg-slate-900" style="height:min(75vw,480px)">
    <img id="galImg" src="{{ $urls[0] }}" alt="{{ $ad->title }}" class="max-h-full max-w-full object-contain" draggable="false">
    <span id="galNum" class="absolute right-3 top-3 rounded-full bg-black/60 px-3 py-1 text-sm font-semibold text-white">1/{{ $n }}</span>
    @if($n > 1)
    <button type="button" id="galPrev" aria-label="Pichli photo" class="absolute left-3 top-1/2 flex h-12 w-12 -translate-y-1/2 items-center justify-center rounded-full bg-white/90 text-3xl font-bold leading-none shadow hover:bg-white">&#8249;</button>
    <button type="button" id="galNext" aria-label="Agli photo" class="absolute right-3 top-1/2 flex h-12 w-12 -translate-y-1/2 items-center justify-center rounded-full bg-white/90 text-3xl font-bold leading-none shadow hover:bg-white">&#8250;</button>
    @endif
  </div>
  @if($n > 1)
  <div id="galThumbs" class="mt-2 flex gap-2 overflow-x-auto pb-1">@foreach($urls as $k => $u)<img src="{{ $u }}" data-i="{{ $k }}" alt="" class="h-16 w-20 shrink-0 cursor-pointer rounded border-2 border-transparent object-cover">@endforeach</div>
  @endif
</div>
<script>
(function () {
  var g = document.getElementById('gal'); if (!g) return;
  var urls = @json($urls), i = 0, x0 = null;
  var img = document.getElementById('galImg'), num = document.getElementById('galNum');
  var th = document.querySelectorAll('#galThumbs img');
  function show(k) {
    i = (k + urls.length) % urls.length;
    img.src = urls[i];
    num.textContent = (i + 1) + '/' + urls.length;
    th.forEach(function (t, j) { t.style.borderColor = j === i ? '#047857' : 'transparent'; });
  }
  var p = document.getElementById('galPrev'), n = document.getElementById('galNext');
  if (p) p.onclick = function () { show(i - 1); };
  if (n) n.onclick = function () { show(i + 1); };
  th.forEach(function (t) { t.onclick = function () { show(+t.dataset.i); }; });
  document.addEventListener('keydown', function (e) {
    if (/INPUT|TEXTAREA|SELECT/.test(e.target.tagName) || urls.length < 2) return;
    if (e.key === 'ArrowLeft') show(i - 1);
    if (e.key === 'ArrowRight') show(i + 1);
  });
  g.addEventListener('touchstart', function (e) { x0 = e.touches[0].clientX; }, { passive: true });
  g.addEventListener('touchend', function (e) {
    if (x0 === null || urls.length < 2) return;
    var d = e.changedTouches[0].clientX - x0;
    if (Math.abs(d) > 40) show(i + (d < 0 ? 1 : -1));
    x0 = null;
  });
  show(0);
})();
</script>
@else
<div class="flex h-48 items-center justify-center rounded-xl bg-slate-100 text-slate-400">Photo nahi lagayi gayi</div>
@endif
{{-- END --}}
