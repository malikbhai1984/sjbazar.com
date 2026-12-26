<div id="olxAuthModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/65 p-4 backdrop-blur-sm" role="dialog" aria-modal="true">
  <div class="relative w-full max-w-md overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-2xl">
    <div class="h-1.5 w-full bg-gradient-to-r from-emerald-950 via-emerald-700 to-amber-400"></div>
    <button type="button" onclick="closeOlxAuthModal()" class="absolute right-4 top-4 h-9 w-9 rounded-full bg-slate-100 text-lg font-bold text-slate-600 hover:bg-slate-200">&times;</button>
    <div class="p-6">
      <div class="mb-4 text-center">
        <div class="mx-auto mb-2 flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-950 font-extrabold text-amber-300">JD</div>
        <h2 id="olxAuthTitle" class="text-lg font-bold text-slate-900">Login into janaydey.com</h2>
      </div>
      <div class="mb-4 grid grid-cols-2 rounded-xl bg-slate-100 p-1 text-sm font-semibold">
        <button type="button" id="tabLoginBtn" onclick="switchAuthMode('login')" class="rounded-lg py-2 bg-white text-emerald-950 shadow-sm">Login</button>
        <button type="button" id="tabRegisterBtn" onclick="switchAuthMode('register')" class="rounded-lg py-2 text-slate-600">Register</button>
      </div>
      <div id="authLoginPanel" class="space-y-3">
        <a href="{{ route('social.redirect', 'google') }}" class="flex w-full items-center justify-center gap-2 rounded-xl border border-slate-200 py-2.5 text-sm font-semibold text-slate-800 hover:bg-slate-50"><span class="font-extrabold text-rose-600">G</span>Login with Google</a>
        <a href="{{ route('social.redirect', 'facebook') }}" class="flex w-full items-center justify-center gap-2 rounded-xl border border-slate-200 py-2.5 text-sm font-semibold text-slate-800 hover:bg-slate-50"><span class="font-extrabold text-blue-600">f</span>Login with Facebook</a>
        <div class="text-center text-xs text-slate-400">Or</div>
        <form method="POST" action="{{ route('login') }}" class="space-y-2.5">@csrf
          <input type="email" name="email" required placeholder="Email" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm">
          <div style="position:relative"><input type="password" name="password" required placeholder="Password" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm" style="padding-right:40px"><button type="button" onclick="togglePwd(this)" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:0;cursor:pointer;font-size:16px;">👁</button></div>
          <button type="submit" class="w-full rounded-xl bg-emerald-950 py-2.5 text-sm font-bold text-amber-300">Login with Email</button>
        </form>
        @if (Route::has('login.phone'))<a href="{{ route('login.phone') }}" class="block w-full rounded-xl border border-emerald-900/20 bg-emerald-50 py-2 text-center text-sm font-semibold text-emerald-950">Login with Phone</a>@endif
        <p class="text-center text-xs text-slate-600">New to janaydey.com? <button type="button" onclick="switchAuthMode('register')" class="font-bold text-emerald-800 underline">Create an account</button></p>
      </div>
      <div id="authRegisterPanel" class="hidden space-y-3">
        <a href="{{ route('social.redirect', 'google') }}" class="flex w-full items-center justify-center gap-2 rounded-xl border border-slate-200 py-2.5 text-sm font-semibold text-slate-800 hover:bg-slate-50"><span class="font-extrabold text-rose-600">G</span>Register with Google</a>
        <a href="{{ route('social.redirect', 'facebook') }}" class="flex w-full items-center justify-center gap-2 rounded-xl border border-slate-200 py-2.5 text-sm font-semibold text-slate-800 hover:bg-slate-50"><span class="font-extrabold text-blue-600">f</span>Register with Facebook</a>
        <div class="text-center text-xs text-slate-400">Or</div>
        <form method="POST" action="{{ route('register') }}" class="space-y-2.5">@csrf
          <input type="text" name="name" required placeholder="Full Name" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm">
          <input type="email" name="email" required placeholder="Email" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm">
          <div style="position:relative"><input type="password" name="password" required placeholder="Password" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm" style="padding-right:40px"><button type="button" onclick="togglePwd(this)" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:0;cursor:pointer;font-size:16px;">👁</button></div>
          <div style="position:relative"><input type="password" name="password_confirmation" required placeholder="Confirm Password" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm" style="padding-right:40px"><button type="button" onclick="togglePwd(this)" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:0;cursor:pointer;font-size:16px;">👁</button></div>
          <select name="signup_city" required class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm"><option value="">Apni city chunein</option>@foreach(\App\Models\City::orderBy('name')->pluck('name') as $c)<option>{{ $c }}</option>@endforeach</select>
          <button type="submit" class="w-full rounded-xl bg-amber-400 py-2.5 text-sm font-extrabold text-emerald-950">Create Account</button>
        </form>
        <p class="text-center text-xs text-slate-600">Already have an account? <button type="button" onclick="switchAuthMode('login')" class="font-bold text-emerald-800 underline">Login here</button></p>
      </div>
    </div>
  </div>
</div>
<script>
function switchAuthMode(m){const r=m==='register';document.getElementById('authLoginPanel').classList.toggle('hidden',r);document.getElementById('authRegisterPanel').classList.toggle('hidden',!r);document.getElementById('olxAuthTitle').textContent=r?'Create your janaydey.com account':'Login into janaydey.com';document.getElementById('tabLoginBtn').className=r?'rounded-lg py-2 text-slate-600':'rounded-lg py-2 bg-white text-emerald-950 shadow-sm';document.getElementById('tabRegisterBtn').className=r?'rounded-lg py-2 bg-white text-emerald-950 shadow-sm':'rounded-lg py-2 text-slate-600';}
function openOlxAuthModal(m='login'){const el=document.getElementById('olxAuthModal');if(!el)return;switchAuthMode(m);el.classList.remove('hidden');el.classList.add('flex');}
function closeOlxAuthModal(){const el=document.getElementById('olxAuthModal');if(!el)return;el.classList.add('hidden');el.classList.remove('flex');}
document.addEventListener('click',e=>{const el=document.getElementById('olxAuthModal');if(el&&e.target===el)closeOlxAuthModal();});
document.addEventListener('keydown',e=>{if(e.key==='Escape')closeOlxAuthModal();});
</script>
<script>function togglePwd(b){var i=b.previousElementSibling;if(i.type==="password"){i.type="text";b.textContent="🙈";}else{i.type="password";b.textContent="👁";}}</script>
