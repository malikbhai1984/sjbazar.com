<div class="mt-4 rounded-xl border bg-white p-5 text-sm">
  <div class="flex flex-wrap justify-between gap-2"><b>Ad ID: {{ $ad->id }}</b><span>Seller ID: {{ $ad->user_id }}</span></div>
  <h2 class="mt-4 font-bold">Mehfooz khareedari ke liye</h2>
  <ul class="list-disc pl-5"><li>Cheez dekhe baghair advance paise na dein.</li><li>Din mein kisi public jagah par milen.</li><li>OTP, PIN ya ATM card ki maloomat kisi ko na dein.</li><li>Bohat sasti qeemat par ehtiyat karen.</li></ul>
  @if(session('reported'))<p class="mt-3 font-bold text-emerald-700">Shukriya, aap ki report mil gayi.</p>@endif
  @guest<a href="{{ route('login') }}" class="mt-3 inline-block font-bold text-red-600">&#9873; Report this ad (login karen)</a>@endguest
  @auth @if(auth()->id() !== $ad->user_id)
  <details class="mt-3"><summary class="cursor-pointer font-bold text-red-600">&#9873; Report this ad</summary>
    <form method="POST" action="{{ route('ads.report', $ad) }}" class="mt-3 space-y-2">@csrf
      <select name="reason" required class="w-full"><option value="">Wajah chunen</option>@foreach(\App\Models\Report::REASONS as $reason)<option>{{ $reason }}</option>@endforeach</select>
      <textarea name="note" maxlength="255" placeholder="Tafseel (zaroori nahi)" class="w-full"></textarea>
      <button class="rounded-lg bg-red-600 px-5 py-2 text-white">Report bhejen</button>
    </form>
  </details>
  @endif @endauth
</div>