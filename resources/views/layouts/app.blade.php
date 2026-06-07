<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Magang Kelurahan Inhoftank')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: { DEFAULT: '#0c2340', light: '#1a3a5c', fg: '#fafafa' },
                        accent:  { DEFAULT: '#c9a84c', light: '#e8c878' },
                        success: '#16a34a', warning: '#d97706', danger: '#dc2626',
                    },
                    fontFamily: {
                        display: ['"Playfair Display"', 'serif'],
                        sans: ['Inter', 'sans-serif'],
                    },
                },
            },
        };
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; background: #f7f6f2; color: #1a1a1a; }
        .font-display { font-family: 'Playfair Display', serif; }
        .gradient-hero { background: linear-gradient(135deg, #0c2340 0%, #1a3a5c 100%); }
        .shadow-elegant { box-shadow: 0 10px 30px -10px rgba(12, 35, 64, 0.25); }
    </style>
</head>
<body class="min-h-screen flex flex-col">
    {{-- Navbar --}}
    <nav class="bg-white border-b border-gray-200 sticky top-0 z-40">
        <div class="container mx-auto px-4 h-16 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <div class="w-9 h-9 rounded-lg gradient-hero flex items-center justify-center text-accent font-display text-lg">K</div>
                <div>
                    <p class="font-display text-primary leading-tight">Kelurahan Inhoftank</p>
                    <p class="text-[10px] uppercase tracking-widest text-gray-500">Pendaftaran Magang</p>
                </div>
            </a>
            <div class="hidden md:flex items-center gap-6 text-sm font-medium">
                <a href="{{ route('home') }}" class="hover:text-accent">Beranda</a>
                <a href="{{ route('informasi') }}" class="hover:text-accent">Informasi</a>
                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.index') }}" class="hover:text-accent">Dasbor Admin</a>
                    @else
                        <a href="{{ route('status.index') }}" class="hover:text-accent">Status Saya</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">@csrf
                        <button class="text-danger hover:underline">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="hover:text-accent">Masuk</a>
                    <a href="{{ route('register') }}" class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary-light">Daftar</a>
                @endauth
            </div>
        </div>
    </nav>

    {{-- Flash messages --}}
    @if(session('success'))
        <div class="container mx-auto px-4 mt-4">
            <div class="bg-success/10 border border-success/30 text-success px-4 py-3 rounded-lg text-sm">{{ session('success') }}</div>
        </div>
    @endif
    @if(session('info'))
        <div class="container mx-auto px-4 mt-4">
            <div class="bg-blue-50 border border-blue-200 text-blue-700 px-4 py-3 rounded-lg text-sm">{{ session('info') }}</div>
        </div>
    @endif
    @if($errors->any())
        <div class="container mx-auto px-4 mt-4">
            <div class="bg-danger/10 border border-danger/30 text-danger px-4 py-3 rounded-lg text-sm">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                </ul>
            </div>
        </div>
    @endif

    <main class="flex-1">@yield('content')</main>

    {{-- Footer --}}
    <footer class="gradient-hero text-white mt-16">
        <div class="container mx-auto px-4 py-10 grid md:grid-cols-3 gap-8">
            <div>
                <p class="font-display text-xl text-accent">Kelurahan Inhoftank</p>
                <p class="text-sm text-white/70 mt-2">Jl. Inhoftank, Kec. Regol, Kota Bandung, Jawa Barat</p>
            </div>
            <div>
                <p class="font-semibold text-accent mb-2">Tautan</p>
                <ul class="space-y-1 text-sm text-white/70">
                    <li><a href="{{ route('home') }}">Beranda</a></li>
                    <li><a href="{{ route('informasi') }}">Informasi Magang</a></li>
                    <li><a href="{{ route('register') }}">Daftar Sekarang</a></li>
                </ul>
            </div>
            <div>
                <p class="font-semibold text-accent mb-2">Kontak</p>
                <p class="text-sm text-white/70">kelurahan.inhoftank@bandung.go.id</p>
            </div>
        </div>
        <div class="border-t border-white/10 text-center text-xs text-white/50 py-4">
            © {{ date('Y') }} Kelurahan Inhoftank. All rights reserved.
        </div>
    </footer>
</body>
</html>
