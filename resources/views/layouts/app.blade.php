<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WMS Gudang P2 - v2</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100 text-slate-800 min-h-screen flex flex-col">
    <!-- Navbar -->
    <nav class="bg-slate-900 text-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center space-x-6">
                <a href="{{ route('dashboard') }}" class="font-bold text-lg tracking-wide flex items-center gap-2">
                    <span class="bg-emerald-500 text-slate-950 px-2 py-0.5 rounded font-extrabold text-sm">P2</span>
                    <span>WMS Pallet Monitor</span>
                </a>
                <div class="hidden md:flex space-x-2 text-sm">
                    <a href="{{ route('dashboard') }}"
                        class="px-3 py-2 rounded-md {{ request()->routeIs('dashboard') ? 'bg-slate-800 text-emerald-400 font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                        Dashboard Harian
                    </a>
                    <a href="{{ route('reports.index') }}"
                        class="px-3 py-2 rounded-md {{ request()->routeIs('reports.*') ? 'bg-slate-800 text-emerald-400 font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                        Rekap & Laporan
                    </a>
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('master.index') }}"
                            class="px-3 py-2 rounded-md {{ request()->routeIs('master.*') ? 'bg-slate-800 text-emerald-400 font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                            Master Aset & SKU P2
                        </a>
                    @endif
                </div>
            </div>

            <div class="flex items-center gap-4 text-sm">
                <div class="text-right hidden sm:block">
                    <p class="font-medium text-white">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-slate-400 uppercase">{{ auth()->user()->role }}</p>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="bg-rose-600 hover:bg-rose-700 text-white px-3 py-1.5 rounded-lg text-xs font-semibold transition">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6 flex-1">
        @if (session('success'))
            <div
                class="mb-4 bg-emerald-100 border border-emerald-400 text-emerald-800 px-4 py-3 rounded-xl text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-4 bg-rose-100 border border-rose-400 text-rose-800 px-4 py-3 rounded-xl text-sm font-medium">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 bg-rose-100 border border-rose-400 text-rose-800 px-4 py-3 rounded-xl text-sm">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</body>

</html>
