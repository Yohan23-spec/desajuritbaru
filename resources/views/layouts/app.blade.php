<!doctype html>
<html lang="id" class="light"> {{-- Default class light, akan diubah oleh script --}}
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="description" content="{{ $description ?? 'Website Resmi Pemerintah Desa Jurit Baru, Kecamatan Pringgasela, Kabupaten Lombok Timur.' }}" />
    <meta name="theme-color" content="#115e59" />
    <title>{{ $title ?? 'Desa Jurit Baru | Website Resmi Pemerintah Desa' }}</title>

    <!-- Google Fonts: Outfit (Heading), Inter (Body), Caveat (Handwriting) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@600;700&family=Inter:wght@400;500;600&family=Outfit:wght@400;600;700;800&display=swap" rel="stylesheet">

    <!-- Script Pencegah Flash of Incorrect Theme -->
    <script>
        // Cek preferensi sebelumnya di localStorage atau pengaturan OS
        if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class', // Mengaktifkan mode gelap berbasis class
            theme: {
                extend: {
                    colors: {
                        primary: '#115e59', // Teal 800 - Hijau khas instansi/desa
                        'primary-dark': '#0f4c48',
                        'primary-light': '#ecfdf5',
                    },
                    fontFamily: {
                        body: ['Inter', 'sans-serif'],
                        heading: ['Outfit', 'sans-serif'],
                        handwriting: ['Caveat', 'cursive'],
                    }
                }
            }
        }
    </script>

    <!-- File CSS Global -->
    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
</head>
<body class="min-h-screen bg-slate-50 dark:bg-slate-900 text-slate-700 dark:text-slate-300 antialiased font-body relative overflow-x-hidden flex flex-col transition-colors duration-300">
    <a class="skip-link sr-only focus:not-sr-only" href="#konten">Lewati ke konten</a>

    <!-- Header / Navbar -->
    @include('components.header')

    <!-- Konten Utama -->
    <div class="flex-grow pt-20">
        @yield('content')
    </div>

    <!-- Footer & WhatsApp Widget -->
    @include('components.footer')
    @include('components.whatsapp')

    <!-- Logika Toggle Dark Mode -->
    <script>
        // Ambil elemen tombol toggle (Bisa lebih dari satu jika ada di versi mobile dan desktop)
        const themeToggleBtns = document.querySelectorAll('.theme-toggle-btn');
        const themeToggleDarkIcons = document.querySelectorAll('.theme-toggle-dark-icon');
        const themeToggleLightIcons = document.querySelectorAll('.theme-toggle-light-icon');

        // Fungsi mengatur tampilan ikon awal
        function setIconVisibility() {
            if (document.documentElement.classList.contains('dark')) {
                themeToggleLightIcons.forEach(icon => icon.classList.remove('hidden'));
                themeToggleDarkIcons.forEach(icon => icon.classList.add('hidden'));
            } else {
                themeToggleLightIcons.forEach(icon => icon.classList.add('hidden'));
                themeToggleDarkIcons.forEach(icon => icon.classList.remove('hidden'));
            }
        }

        // Panggil fungsi saat pertama dimuat
        setIconVisibility();

        // Event listener saat tombol diklik
        themeToggleBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                // Balik status class di HTML
                document.documentElement.classList.toggle('dark');
                
                // Simpan ke localStorage
                if (document.documentElement.classList.contains('dark')) {
                    localStorage.setItem('color-theme', 'dark');
                } else {
                    localStorage.setItem('color-theme', 'light');
                }
                
                // Perbarui ikon
                setIconVisibility();
            });
        });
    </script>
</body>
</html>