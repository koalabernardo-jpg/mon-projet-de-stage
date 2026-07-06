<x-guest-layout>

    <div style="min-height:100vh; display:flex; align-items:center; justify-content:center;
                background:#e8f1fb;
                background-image:
                    radial-gradient(ellipse 80% 50% at 0% 0%,   rgba(30,136,229,0.15) 0%, transparent 60%),
                    radial-gradient(ellipse 60% 50% at 100% 100%, rgba(99,179,237,0.12) 0%, transparent 55%);
                font-family:'Inter', sans-serif; padding:20px">

        <div style="width:100%; max-width:420px">

           <!-- Logo + nom -->
<div style="text-align:center; margin-bottom:32px; display:flex;
            flex-direction:column; align-items:center">
    <img src="{{ asset('image/logo-anptic.jpeg') }}"
         alt="Logo ANPTIC"
         style="width:130px; height:130px; object-fit:contain;
                border-radius:20px; margin-bottom:16px;
                box-shadow:0 10px 30px rgba(30,136,229,0.25)">
    <div style="font-size:24px; font-weight:700; color:#1a237e">SIGSAR</div>
    <div style="font-size:13px; color:#64748b; margin-top:2px">
        ANPTIC · Gestion des stocks et affectations
    </div>
</div>
            <!-- Carte glassmorphism -->
            <div style="background:rgba(255,255,255,0.65); backdrop-filter:blur(16px);
                        -webkit-backdrop-filter:blur(16px);
                        border:1px solid rgba(255,255,255,0.85);
                        border-radius:18px;
                        box-shadow:0 8px 32px rgba(30,136,229,0.12);
                        padding:32px">

                <!-- Session Status -->
                @if (session('status'))
                    <div style="background:rgba(34,197,94,0.1); border:1px solid rgba(34,197,94,0.3);
                                color:#15803d; border-radius:10px; padding:10px 14px;
                                font-size:13px; margin-bottom:18px">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <!-- Email -->
                    <div style="margin-bottom:16px">
                        <label style="font-size:12.5px; font-weight:600; color:#64748b;
                                      margin-bottom:6px; display:block">Email</label>
                        <input id="email" type="email" name="email"
                               value="{{ old('email') }}" required autofocus autocomplete="username"
                               style="width:100%; background:rgba(255,255,255,0.7);
                                      border:1px solid rgba(30,136,229,0.2); border-radius:10px;
                                      padding:10px 14px; font-size:13.5px; color:#1a237e">
                        @error('email')
                            <div style="color:#ef4444; font-size:12px; margin-top:4px">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div style="margin-bottom:14px">
                        <label style="font-size:12.5px; font-weight:600; color:#64748b;
                                      margin-bottom:6px; display:block">Mot de passe</label>
                        <input id="password" type="password" name="password" required
                               autocomplete="current-password"
                               style="width:100%; background:rgba(255,255,255,0.7);
                                      border:1px solid rgba(30,136,229,0.2); border-radius:10px;
                                      padding:10px 14px; font-size:13.5px; color:#1a237e">
                        @error('password')
                            <div style="color:#ef4444; font-size:12px; margin-top:4px">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Remember + forgot -->
                    <div style="display:flex; align-items:center; justify-content:space-between;
                                margin-bottom:24px">
                        <label style="display:flex; align-items:center; gap:6px;
                                      font-size:12.5px; color:#64748b; cursor:pointer">
                            <input type="checkbox" name="remember" style="accent-color:#0ea5e9">
                            Se souvenir de moi
                        </label>

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}"
                               style="font-size:12.5px; color:#0ea5e9; text-decoration:none">
                                Mot de passe oublié ?
                            </a>
                        @endif
                    </div>

                    <button type="submit"
                            style="width:100%; background:linear-gradient(135deg,#0ea5e9,#38bdf8);
                                   border:none; color:white; border-radius:10px;
                                   padding:11px; font-size:14px; font-weight:600;
                                   box-shadow:0 4px 14px rgba(30,136,229,0.35);
                                   cursor:pointer">
                        Se connecter
                    </button>
                </form>
            </div>

            <div style="text-align:center; margin-top:20px; font-size:11.5px; color:#94a3b8">
                © {{ date('Y') }} ANPTIC — Système de Gestion des Stocks
            </div>
        </div>
    </div>

</x-guest-layout>