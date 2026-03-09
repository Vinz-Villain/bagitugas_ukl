<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BagiTugas - Landing Page</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;900&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="antialiased overflow-hidden">

    <div class="relative h-screen bg-cover bg-center bg-no-repeat flex flex-col justify-between" 
         style="background-image: url('{{ asset('images/bg_mountain.png') }}');">
        
        <div class="absolute inset-0 bg-blue-400/10"></div>

        <nav class="relative flex items-center justify-between px-16 py-10 z-10">
            <div class="text-white text-3xl font-bold tracking-tight">BagiTugas.</div>
            <div class="hidden md:flex space-x-12 text-white font-semibold items-center text-xl">
                <a href="#" class="hover:opacity-80 transition">Beranda</a>
                <a href="#" class="hover:opacity-80 transition">Tentang Kami</a>
                <a href="#" class="hover:opacity-80 transition">Contact</a>
                <a href="#" class="bg-[#2B59C3] hover:bg-blue-800 px-10 py-2 rounded-full shadow-lg transition text-white">Masuk</a>
            </div>
        </nav>

        <main class="relative flex flex-row items-end justify-between px-20 pb-0 z-10 w-full">
            
            <div class="text-white mb-700"> <h1 class="text-[120px] font-black leading[0.8] tracking-tighter mb-10 drop-shadow-md">
                    Bagi<br>Tugas
                </h1>
                
                <div class="flex items-center gap-6">
                    <p class="text-3xl font-bold leading-tight drop-shadow-sm">
                        Klik Tugasnya,<br>Gas Kerjanya.
                    </p>
                    <button class="bg-[#2B59C3] hover:bg-blue-800 text-white px-10 py-3 rounded-2xl text-2xl font-black shadow-2xl transition-all">
                        Masuk
                    </button>
                </div>
            </div>

            <div class="flex items-end self-end">
                <img src="{{ asset('images/icon_ukl.png') }}" 
                     alt="Karakter Koala" 
                     class="w-[500px] md:w-[700px] object-contain"> </div>

        </main>
    </div>

</body>
</html>