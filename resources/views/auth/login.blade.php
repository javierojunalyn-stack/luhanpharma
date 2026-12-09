<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - LuhanPharma</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Baguet+Script&family=Playfair+Display:ital,wght@0,700;1,500&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
        .font-display { font-family: 'Playfair Display', serif; }
        .font-script { font-family: 'Baguet Script', cursive; }
        .bg-pharmacy {
    background-image:
        linear-gradient(135deg, rgba(236, 253, 245, .50), rgba(167, 243, 208, .30)),
        url('/images/pharmacy-bg.jpg');
    background-size: cover;
    background-position: center;

        }
    </style>
</head>
<body class="min-h-screen bg-pharmacy flex items-center justify-center p-4">

    <div class="w-full max-w-6xl flex flex-col md:flex-row items-center justify-between gap-10">

        {{-- Kaliwa: branding --}}
        <div class="hidden md:block flex-1 max-w-md">
            <div class="flex items-center gap-3 mb-1">
                <svg viewBox="0 0 64 64" class="w-16 h-16">
                    <path d="M24 4h16v20h20v16H40v20H24V40H4V24h20z" fill="#0f766e"/>
                    <path d="M20 46C20 28 32 18 52 16 52 34 42 46 20 46z" fill="#34d399" stroke="#fff" stroke-width="2"/>
                </svg>
                <h1 class="font-script text-6xl text-teal-800">LuhanPharma</h1>
            </div>
            <p class="text-2xl text-teal-600 ml-20 mb-6">Management System</p>

            <p class="font-display italic text-teal-800 mb-5">Your Health, Our Priority</p>

            <ul class="space-y-4 text-teal-900">
                <li class="flex items-center gap-3"><span class="text-xl">🛡️</span> Manage Medicines Efficiently</li>
                <li class="flex items-center gap-3"><span class="text-xl">📈</span> Track Inventory in Real-Time</li>
                <li class="flex items-center gap-3"><span class="text-xl">👥</span> Provide Better Healthcare Service</li>
            </ul>
        </div>

        {{-- Kanan: login card --}}
        <div class="w-full max-w-md bg-white rounded-3xl shadow-2xl p-8">
            <div class="flex justify-center mb-2">
                <svg viewBox="0 0 64 64" class="w-14 h-14">
                    <path d="M24 4h16v20h20v16H40v20H24V40H4V24h20z" fill="#0f766e"/>
                    <path d="M20 46C20 28 32 18 52 16 52 34 42 46 20 46z" fill="#34d399" stroke="#fff" stroke-width="2"/>
                </svg>
            </div>
            <h2 class="text-3xl font-semibold text-center text-teal-800 mb-6">Welcome Back!</h2>

            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf

                {{-- Email --}}
                <div>
                    <div class="flex items-center gap-2 border border-gray-300 rounded-lg px-3 py-2 focus-within:border-teal-600">
                        <span class="text-gray-400">👤</span>
                        <input type="email" name="email" value="{{ old('email') }}"
                               placeholder="Email" autofocus
                               class="w-full outline-none text-sm">
                    </div>
                    @error('email')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Password --}}
                <div>
                    <div class="flex items-center gap-2 border border-gray-300 rounded-lg px-3 py-2 focus-within:border-teal-600">
                        <span class="text-gray-400">🔒</span>
                        <input type="password" name="password" id="password"
                               placeholder="Password"
                               class="w-full outline-none text-sm">
                        <button type="button" id="toggle-password" class="text-teal-700" title="Show/Hide password">👁</button>
                    </div>
                    @error('password')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between text-sm">
                    <label class="flex items-center gap-2 text-gray-700">
                        <input type="checkbox" name="remember" class="rounded"> Remember Me
                    </label>
                    <a href="#" onclick="alert('Makipag-ugnayan sa admin para i-reset ang password mo.'); return false;"
                       class="text-teal-600">Forgot Password?</a>
                </div>

                <button class="w-full py-2.5 rounded-lg text-white font-medium bg-gradient-to-r from-teal-800 to-emerald-500 hover:opacity-90">
                    Log In
                </button>
            </form>

            <p class="text-center text-sm text-gray-500 mt-5">
                Walang account? Makipag-ugnayan sa admin.
            </p>
        </div>
    </div>

    <script>
        document.getElementById('toggle-password').addEventListener('click', () => {
            const input = document.getElementById('password');
            input.type = input.type === 'password' ? 'text' : 'password';
        });
    </script>
</body>
</html>