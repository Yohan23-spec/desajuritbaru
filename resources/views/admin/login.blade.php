<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | Desa Jurit Baru</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
</head>
<body class="bg-slate-100 font-body min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-md bg-white rounded-3xl shadow-xl border border-slate-200 overflow-hidden">
        <div class="bg-[#14532D] p-8 text-center text-white">
            <h1 class="font-heading text-2xl font-bold">Admin Jurit Baru</h1>
            <p class="text-xs text-emerald-200 mt-1">Masuk untuk mengelola sistem informasi desa</p>
        </div>

        <div class="p-8">
            @if(session('success'))
                <div class="mb-4 rounded-xl bg-emerald-50 p-4 text-sm text-emerald-800 border border-emerald-200">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-4 rounded-xl bg-red-50 p-4 text-sm text-red-700 border border-red-200">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('login.perform') }}" method="POST" class="space-y-5">
                @csrf
                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-700 mb-1">Alamat Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-slate-900 focus:border-[#14532D] focus:outline-none focus:ring-2 focus:ring-[#14532D]/20 transition"
                        placeholder="admin@juritbaru.desa.id">
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-slate-700 mb-1">Password</label>
                    <input type="password" id="password" name="password" required
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-slate-900 focus:border-[#14532D] focus:outline-none focus:ring-2 focus:ring-[#14532D]/20 transition"
                        placeholder="••••••••">
                </div>

                <div class="flex items-center justify-between text-sm">
                    <label class="flex items-center gap-2 cursor-pointer text-slate-600">
                        <input type="checkbox" name="remember" class="rounded border-slate-300 text-[#14532D] focus:ring-[#14532D]">
                        Ingat Saya
                    </label>
                </div>

                <button type="submit" class="button-primary w-full !bg-[#14532D] hover:!bg-[#0e3b20] text-white py-3 font-semibold shadow-md">
                    Masuk ke Dashboard
                </button>
            </form>

            <div class="mt-6 text-center">
                <a href="{{ url('/') }}" class="text-xs text-slate-500 hover:text-[#14532D] transition">&larr; Kembali ke Website Publik</a>
            </div>
        </div>
    </div>

</body>
</html>