<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Landing Page Edufin - Tiruan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#e0f0ff] min-h-screen font-sans flex flex-col">

    <header class="p-6">
        <div class="container mx-auto flex items-center">
            
            <div class="text-3xl font-bold tracking-tight text-slate-800">
                EDUFIN
            </div>

        </div>
    </header>

    <main class="flex-grow flex items-center justify-center p-6 text-center">
        <div class="flex flex-col items-center">

            <h1 class="text-5xl md:text-7xl font-bold text-slate-900 leading-tight mb-8">
                Dompet Digital<br>Pendidikan
            </h1>

           <div class="w-full max-w-md md:max-w-lg mb-10 flex justify-center">
            <img src="{{ asset('images/logooedufin.png') }}" 
                 alt="Ilustrasi Dompet Digital" 
                 class="w-full h-auto object-contain"> 
                 </div>

            <p class="text-lg md:text-xl text-slate-800 leading-relaxed max-w-2xl mb-12">
                Kelola pembayaran SPP, donasi, dan pinjaman<br>pendidikan dalam satu aplikasi
            </p>

           <a href="{{ route('login') }}" class="bg-[#3b82f6] text-white font-bold py-4 px-12 rounded-full shadow-xl hover:bg-blue-600 transition-all text-xl inline-block">
    Masuk
</a>

        </div>
    </main>

</body>
</html>