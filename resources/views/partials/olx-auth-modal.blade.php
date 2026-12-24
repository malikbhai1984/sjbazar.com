<div
    id="olxAuthModal"
    class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/65 p-4 backdrop-blur-sm"
    role="dialog"
    aria-modal="true"
    aria-labelledby="olxAuthTitle"
>
    <div class="relative w-full max-w-md overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-2xl">
        <div class="h-1.5 w-full bg-gradient-to-r from-emerald-950 via-emerald-700 to-amber-400"></div>

        <button
            type="button"
            onclick="closeOlxAuthModal()"
            aria-label="Close modal"
            class="absolute right-4 top-4 flex h-9 w-9 items-center justify-center rounded-full bg-slate-100 text-lg font-semibold text-slate-600 transition hover:bg-slate-200 hover:text-slate-900"
        >
            &times;
        </button>

        <div class="p-6 sm:p-7">
            <div class="mb-5 text-center">
                <div class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-950 text-lg font-extrabold tracking-tight text-amber-300 shadow-md ring-4 ring-emerald-50">
                    JD
                </div>
                <h2 id="olxAuthTitle" class="text-xl font-bold tracking-tight text-slate-900">
                    Login into your janaydey.com account
                </h2>
                <p id="olxAuthSubtitle" class="mt-1 text-xs text-slate-500">
                    Buy &amp; sell faster across Pakistan
                </p>
            </div>

            <div class="mb-5 grid grid-cols-2 rounded-2xl bg-slate-100 p-1 text-sm font-semibold">
                <button
                    type="button"
                    id="tabLoginBtn"
                    onclick="switchAuthMode('login')"
                    class="rounded-xl py-2 transition"
                >
                    Login
                </button>
                <button
                    type="button"
                    id="tabRegisterBtn"
                    onclick="switchAuthMode('register')"
                    class="rounded-xl py-2 transition"
                >
                    Register
                </button>
            </div>

            <div id="authLoginPanel" class="space-y-4">
                <div class="space-y-2.5">
                    <a
                        href="{{ route('social.redirect', 'google') }}"
                        class="flex w-full items-center justify-center gap-3 rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-800 shadow-sm transition hover:border-slate-300 hover:bg-slate-50"
                    >
                        <span class="flex h-5 w-5 items-center justify-center rounded-full bg-rose-50 text-xs font-extrabold text-rose-600">G</span>
                        <span>Login with Google</span>
                    </a>

                    <a
                        href="{{ route('social.redirect', 'facebook') }}"
                        class="flex w-full items-center justify-center gap-3 rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-800 shadow-sm transition hover:bg-slate-50"
                    >
                        <span class="flex h-5 w-5 items-center justify-center rounded-full bg-blue-50 text-xs font-extrabold text-blue-600">f</span>
                        <span>Login with Facebook</span>
                    </a>
                </div>

                <div class="relative my-4 flex items-center gap-3 text-xs font-medium text-slate-400">
                    <span class="h-px flex-1 bg-slate-200"></span>
                    <span>Or</span>
                    <span class="h-px flex-1 bg-slate-200"></span>
                </div>

                <form method="POST" action="{{ route('login') }}" class="space-y-3">
                    @csrf
                    <div>
                        <label class="mb-1 block text-xs font-semibold text-slate-700">Email</label>
                        <input
                            type="email"
                            name="email"
                            required
                            placeholder="name@example.com"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-sm text-slate-900 outline-none transition focus:border-emerald-700 focus:bg-white focus:ring-4 focus:ring-emerald-500/15"
                        >
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-semibold text-slate-700">Password</label>
                        <input
                            type="password"
                            name="password"
                            required
                            placeholder="••••••••"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-sm text-slate-900 outline-none transition focus:border-emerald-700 focus:bg-white focus:ring-4 focus:ring-emerald-500/15"
                        >
                    </div>
                    <button
                        type="submit"
                        class="w-full rounded-xl bg-emerald-950 px-4 py-3 text-sm font-bold text-amber-300 shadow-md transition hover:bg-emerald-900"
                    >
                        Login with Email
                    </button>
                </form>

                @if (Route::has('login.phone'))
                    <a
                        href="{{ route('login.phone') }}"
                        class="block w-full rounded-xl border border-emerald-900/20 bg-emerald-50/60 px-4 py-2.5 text-center text-sm font-semibold text-emerald-950 transition hover:bg-emerald-100/70"
                    >
                        Login with Phone
                    </a>
                @endif

                <p class="pt-2 text-center text-xs text-slate-600">
                    New to janaydey.com?
                    <button
                        type="button"
                        onclick="switchAuthMode('register')"
                        class="font-bold text-emerald-800 underline underline-offset-2 hover:text-emerald-950"
                    >
                        Create an account
                    </button>
                </p>
            </div>

            <div id="authRegisterPanel" class="hidden space-y-4">
                <div class="grid grid-cols-2 gap-2.5">
                    <a
                        href="{{ route('social.redirect', 'google') }}"
                        class="flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs font-semibold text-slate-800 shadow-sm transition hover:bg-slate-50"
                    >
                        <span class="font-extrabold text-rose-600">G</span>
                        <span>Google</span>
                    </a>
                    <a
                        href="{{ route('social.redirect', 'facebook') }}"
                        class="flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs font-semibold text-slate-800 shadow-sm transition hover:bg-slate-50"
                    >
                        <span class="font-extrabold text-blue-600">f</span>
                        <span>Facebook</span>
                    </a>
                </div>

                <div class="relative flex items-center gap-3 text-xs font-medium text-slate-400">
                    <span class="h-px flex-1 bg-slate-200"></span>
                    <span>Or register with email</span>
                    <span class="h-px flex-1 bg-slate-200"></span>
                </div>

                <form method="POST" action="{{ route('register') }}" class="space-y-3">
                    @csrf
                    <div>
                        <label class="mb-1 block text-xs font-semibold text-slate-700">Full Name</label>
                        <input
                            type="text"
                            name="name"
                            required
                            placeholder="Apna naam likhein"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-sm text-slate-900 outline-none transition focus:border-emerald-700 focus:bg-white focus:ring-4 focus:ring-emerald-500/15"
                        >
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-semibold text-slate-700">Email</label>
                        <input
                            type="email"
                            name="email"
                            required
                            placeholder="name@example.com"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-sm text-slate-900 outline-none transition focus:border-emerald-700 focus:bg-white focus:ring-4 focus:ring-emerald-500/15"
                        >
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-semibold text-slate-700">Password</label>
                        <input
                            type="password"
                            name="password"
                            required
                            placeholder="Kam az kam 8 characters"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-sm text-slate-900 outline-none transition focus:border-emerald-700 focus:bg-white focus:ring-4 focus:ring-emerald-500/15"
                        >
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-semibold text-slate-700">Confirm Password</label>
                        <input
                            type="password"
                            name="password_confirmation"
                            required
                            placeholder="Password dobara likhein"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-sm text-slate-900 outline-none transition focus:border-emerald-700 focus:bg-white focus:ring-4 focus:ring-emerald-500/15"
                        >
                    </div>
                    <button
                        type="submit"
                        class="w-full rounded-xl bg-amber-400 px-4 py-3 text-sm font-extrabold text-emerald-950 shadow-md transition hover:bg-amber-300"
                    >
                        Create Account
                    </button>
                </form>

                <p class="pt-1 text-center text-xs text-slate-600">
                    Already have an account?
                    <button
                        type="button"
                        onclick="switchAuthMode('login')"
                        class="font-bold text-emerald-800 underline underline-offset-2 hover:text-emerald-950"
                    >
                        Login here
                    </button>
                </p>
            </div>
        </div>
    </div>
</div>

<script>
    function switchAuthMode(mode) {
        const isRegister = mode === 'register';
        const loginPanel = document.getElementById('authLoginPanel');
        const registerPanel = document.getElementById('authRegisterPanel');
        const tabLogin = document.getElementById('tabLoginBtn');
        const tabRegister = document.getElementById('tabRegisterBtn');
        const title = document.getElementById('olxAuthTitle');
        const subtitle = document.getElementById('olxAuthSubtitle');

        if (loginPanel) loginPanel.classList.toggle('hidden', isRegister);
        if (registerPanel) registerPanel.classList.toggle('hidden', !isRegister);

        if (tabLogin) {
            tabLogin.className = isRegister
                ? 'rounded-xl py-2 text-slate-600 transition hover:text-slate-900'
                : 'rounded-xl bg-white py-2 text-emerald-950 shadow-sm transition';
        }
        if (tabRegister) {
            tabRegister.className = isRegister
                ? 'rounded-xl bg-white py-2 text-emerald-950 shadow-sm transition'
                : 'rounded-xl py-2 text-slate-600 transition hover:text-slate-900';
        }
        if (title) {
            title.textContent = isRegister
                ? 'Create your janaydey.com account'
                : 'Login into your janaydey.com account';
        }
        if (subtitle) {
            subtitle.textContent = isRegister
                ? 'Free mein account banayen aur apni ad post karein'
                : 'Buy & sell faster across Pakistan';
        }
    }

    function openOlxAuthModal(mode = 'login') {
        const modal = document.getElementById('olxAuthModal');
        if (!modal) return;
        switchAuthMode(mode);
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeOlxAuthModal() {
        const modal = document.getElementById('olxAuthModal');
        if (!modal) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    document.addEventListener('click', function (ev) {
        const modal = document.getElementById('olxAuthModal');
        if (modal && ev.target === modal) {
            closeOlxAuthModal();
        }
    });

    document.addEventListener('keydown', function (ev) {
        if (ev.key === 'Escape') {
            closeOlxAuthModal();
        }
    });
</script>
