<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - WMS Gudang P2</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-900 min-h-screen flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-8">
        <div class="text-center mb-6">
            <span class="inline-block bg-emerald-100 text-emerald-700 font-bold text-xs px-3 py-1 rounded-full mb-2">
                GUDANG FINISHED GOODS P2
            </span>
            <h1 class="text-2xl font-extrabold text-slate-800">WMS Pallet Monitor v2</h1>
            <p class="text-sm text-slate-500 mt-1">Cek kapasitas pallet & ruang gudang harian</p>
        </div>

        @if ($errors->any())
            <div class="mb-4 bg-rose-50 border border-rose-300 text-rose-700 px-4 py-2.5 rounded-lg text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email', 'petugas@p2.local') }}" required
                    class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Password</label>
                <input type="password" name="password" value="password" required
                    class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
            </div>
            <button type="submit"
                class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2.5 rounded-xl transition shadow-sm">
                Masuk ke Gudang P2
            </button>
        </form>

        <div class="mt-6 pt-4 border-t border-slate-100 text-xs text-slate-500 space-y-1">
            <p class="font-semibold text-slate-600">Akun Demo Cepat:</p>
            <p>• Petugas: <span class="font-mono">petugas@p2.local</span> | pass: <span
                    class="font-mono">password</span></p>
            <p>• Supervisor: <span class="font-mono">admin@p2.local</span> | pass: <span
                    class="font-mono">password</span></p>
        </div>
    </div>
</body>

</html>
