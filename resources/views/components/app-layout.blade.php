@php
    $links = [
        ['route' => 'dashboard',        'match' => 'dashboard',   'icon' => 'fa-gauge-high',     'label' => 'Dashboard'],
        ['route' => 'medicines.index',  'match' => 'medicines.*', 'icon' => 'fa-pills',          'label' => 'Medicine Management'],
        ['route' => 'stock-ins.index',  'match' => 'stock-ins.*', 'icon' => 'fa-boxes-stacked',  'label' => 'Inventory (Stock-In)'],
        ['route' => 'suppliers.index',  'match' => 'suppliers.*', 'icon' => 'fa-truck',          'label' => 'Supplier Management'],
        ['route' => 'sales.index',      'match' => 'sales.*',     'icon' => 'fa-cart-shopping',  'label' => 'Sales and POS'],
    ];
    if (auth()->user()->role === 'admin') {
        $links[] = ['route' => 'users.index', 'match' => 'users.*', 'icon' => 'fa-user-gear', 'label' => 'User Management'];
    }

    $alerts = \App\Models\Medicine::where('stock', '<', 10)
        ->orWhere('expiry_date', '<=', now()->addDays(30))
        ->count();
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>LuhanPharma</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Baguet+Script&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body { font-family: 'Poppins', sans-serif; }
        .font-script { font-family: 'Baguet Script', cursive; }
    </style>
</head>
<body class="bg-[#effaf6] text-gray-800">
<div class="min-h-screen">

    {{-- Sidebar --}}
    <aside id="sidebar"
           class="fixed inset-y-0 left-0 z-40 w-60 -translate-x-full md:translate-x-0 transition-transform
                  bg-gradient-to-b from-teal-800 to-emerald-600 text-white flex flex-col">
        <div class="flex flex-col items-center pt-6 pb-4">
            <svg viewBox="0 0 64 64" class="w-12 h-12">
                <path d="M24 4h16v20h20v16H40v20H24V40H4V24h20z" fill="#ffffff"/>
                <path d="M20 46C20 28 32 18 52 16 52 34 42 46 20 46z" fill="#34d399" stroke="#0f766e" stroke-width="2"/>
            </svg>
            <span class="font-script text-2xl mt-1">LuhanPharma</span>
        </div>

        <nav class="flex-1 px-3 space-y-1 overflow-y-auto">
            @foreach ($links as $l)
                <a href="{{ route($l['route']) }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm
                          {{ request()->routeIs($l['match']) ? 'bg-white/25 font-semibold' : 'hover:bg-white/10' }}">
                    <i class="fa-solid {{ $l['icon'] }} w-5 text-center"></i>
                    {{ $l['label'] }}
                </a>
            @endforeach
        </nav>

        <form method="POST" action="{{ route('logout') }}" class="p-4 border-t border-white/20">
            @csrf
            <button class="flex items-center gap-3 text-sm hover:opacity-80">
                <i class="fa-solid fa-right-from-bracket w-5 text-center"></i> Logout
            </button>
        </form>
    </aside>

    <div class="md:ml-60 min-w-0">

        {{-- Top bar --}}
        <header class="sticky top-0 z-30 bg-[#effaf6]/90 backdrop-blur px-6 py-3 flex items-center gap-4">
            <button id="menu-btn" class="md:hidden text-teal-800 text-xl">
                <i class="fa-solid fa-bars"></i>
            </button>

            <form method="GET" action="{{ route('medicines.index') }}" class="flex-1 max-w-md">
                <div class="flex items-center gap-2 bg-teal-100 rounded-full px-4 py-2">
                    <i class="fa-solid fa-magnifying-glass text-teal-700 text-sm"></i>
                    <input type="text" name="search" placeholder="Search medicine..."
                           class="bg-transparent outline-none text-sm w-full">
                </div>
            </form>

            <div class="ml-auto flex items-center gap-5">
                <a href="{{ route('dashboard') }}" class="relative text-teal-800" title="Low stock / malapit nang mag-expire">
                    <i class="fa-regular fa-bell text-xl"></i>
                    @if ($alerts > 0)
                        <span class="absolute -top-2 -right-2 bg-red-500 text-white text-[10px] rounded-full w-4 h-4 flex items-center justify-center">
                            {{ $alerts > 9 ? '9+' : $alerts }}
                        </span>
                    @endif
                </a>
                <div class="flex items-center gap-2">
                    <div class="w-9 h-9 rounded-full bg-teal-600 text-white flex items-center justify-center font-semibold">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="hidden sm:block text-sm leading-tight">
                        <p class="font-medium">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-gray-500">{{ ucfirst(auth()->user()->role) }}</p>
                    </div>
                </div>
            </div>
        </header>

        @isset($header)
            <div class="px-6 pt-4 text-teal-900">{{ $header }}</div>
        @endisset

        <main>{{ $slot }}</main>
    </div>
</div>

<script>
    document.getElementById('menu-btn').addEventListener('click', () => {
        document.getElementById('sidebar').classList.toggle('-translate-x-full');
    });
</script>
</body>
</html>