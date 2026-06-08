<x-guest-layout>
    <!-- Tailwind CDN for guaranteed styling -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #ffffff;
        }

        .orange-gradient {
            background: linear-gradient(135deg, #ff7e1b 0%, #ff9e3d 100%);
        }

        .login-card {
            box-shadow: 0 25px 70px rgba(0, 0, 0, 0.07);
            border: 1px solid #f1f5f9;
        }

        .card {
box-shadow: rgba(0, 0, 0, 0.25) 0px 14px 28px, rgba(0, 0, 0, 0.22) 0px 10px 10px;        }
    </style>

    <div class="min-h-screen w-full flex items-center justify-center p-4 lg:p-8 bg-white">
        <div
            class="w-full max-w-[900px] flex flex-col md:flex-row bg-white rounded-[2.5rem] login-card overflow-hidden animate-fade-in card">

            <!-- Left Side: Image (Compact) -->
            <div class="hidden md:block md:w-[45%] relative overflow-hidden bg-gray-900">
                <img src="{{ asset('assets/img/login-bg-new.png') }}"
                    class="absolute inset-0 w-full h-full object-cover opacity-90" alt="Solar Farm">
                <div class="absolute inset-0 bg-gradient-to-tr from-black/60 to-transparent"></div>
                <div class="relative z-10 h-full flex flex-col justify-end p-10 text-white">
                    <h1 class="text-2xl font-extrabold tracking-widest">YASHAM SOLAR ERP</h1>
                    <p class="text-[10px] uppercase tracking-[0.4em] mt-1 opacity-70">Powering A Sustainable Future</p>
                </div>
            </div>

            <!-- Right Side: Form -->
            <div class="flex-1 p-8 lg:p-12">
                <div class="text-center mb-8">
                    <div class="inline-block mb-6 bg-white p-2 rounded-lg">
                        <img src="{{ asset('assets/img/yasham-logo.png') }}" alt="Yasham Solar Erp Logo" 
                            class="h-20 md:h-24 w-auto object-contain mx-auto">
                    </div>
                    {{-- <h3 class="text-2xl font-extrabold text-gray-900 tracking-tight">Welcome Back</h3>
                    <p class="text-gray-400 mt-1 text-sm font-medium">Log in to your account</p> --}}
                </div>

                <!-- Session Status -->
                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('login.submit') }}" class="space-y-4">
                    @csrf

                    <!-- Email -->
                    <div class="space-y-1">
                        <label for="email"
                            class="text-[11px] font-bold uppercase tracking-wider text-gray-400 ml-1">Email
                            Address</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required
                            autofocus
                            class="w-full px-5 py-3.5 bg-gray-50 border-gray-100 border rounded-2xl focus:bg-white focus:border-orange-500/30 focus:ring-4 focus:ring-orange-500/5 transition-all outline-none text-gray-900 text-sm font-medium placeholder-gray-400"
                            placeholder="name@company.com">
                        <x-input-error :messages="$errors->get('email')" class="mt-1 ml-1 text-xs" />
                    </div>

                    <!-- Password -->
                    <div class="space-y-1">
                        <div class="flex justify-between items-center ml-1">
                            <label for="password"
                                class="text-[11px] font-bold uppercase tracking-wider text-gray-400">Password</label>
                            {{-- @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}"
                                    class="text-[10px] font-bold text-orange-600 hover:underline tracking-widest transition-colors">Forgot?</a>
                            @endif --}}
                        </div>
                        <div class="relative">
                            <input id="password" type="password" name="password" required
                                class="w-full px-5 py-3.5 bg-gray-50 border-gray-100 border rounded-2xl focus:bg-white focus:border-orange-500/30 focus:ring-4 focus:ring-orange-500/5 transition-all outline-none text-gray-900 text-sm font-medium placeholder-gray-400"
                                placeholder="••••••••">
                            <button type="button" id="toggle-password"
                                class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-300 hover:text-orange-500 transition-colors">
                                <svg id="eye-icon" class="h-5 w-5" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" stroke-linecap="round"
                                        stroke-linejoin="round" stroke-width="2" />
                                    <path
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"
                                        stroke-linecap="round" stroke-linejoin="round" stroke-width="2" />
                                </svg>
                            </button>
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-1 ml-1 text-xs" />
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center px-1">
                        <input id="remember_me" type="checkbox" name="remember"
                            class="w-4 h-4 text-orange-600 border-gray-300 rounded focus:ring-orange-500 cursor-pointer">
                        <label for="remember_me"
                            class="ml-2 text-xs text-gray-500 font-semibold cursor-pointer">Remember me</label>
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-2">
                        <button type="submit"
                            class="w-full py-3.5 orange-gradient text-white font-bold rounded-2xl shadow-lg shadow-orange-600/20 hover:shadow-orange-600/40 hover:-translate-y-0.5 active:translate-y-0 transition-all duration-300 text-sm uppercase tracking-widest">
                            Log In
                        </button>
                    </div>

                    {{-- <div class="text-center pt-4 border-t border-gray-50 mt-6">
                        <p class="text-xs text-gray-400 font-medium">
                            Don't have an account? <a href="#"
                                class="text-orange-600 font-bold hover:underline transition-all">Contact Us</a>
                        </p> --}}
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('toggle-password').addEventListener('click', function() {
            const input = document.getElementById('password');
            const visible = input.type === 'text';
            input.type = visible ? 'password' : 'text';
            this.classList.toggle('text-orange-500', !visible);
        });
    </script>
</x-guest-layout>
