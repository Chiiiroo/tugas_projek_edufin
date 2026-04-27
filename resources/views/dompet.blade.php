<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dompet - EDUFIN</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-[#0f172a] text-white font-sans min-h-screen flex">

    <aside class="w-64 bg-[#1e293b] flex flex-col p-6 border-r border-slate-700">
        <div class="flex items-center gap-2 mb-10">
             <img src="{{ asset('images/logooedufin.png') }}" alt="Logo" class="w-16">
             <span class="text-xl font-bold tracking-widest uppercase">EDUFIN</span>
        </div>
        <nav class="flex-grow space-y-4">
            <p class="text-slate-400 text-[10px] uppercase font-bold tracking-widest">Menu</p>
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 p-3 text-slate-400 hover:text-white transition">
                <i class="fa-solid fa-house"></i> Dashboard
            </a>
            <a href="{{ route('dompet') }}" class="flex items-center gap-3 bg-slate-700/50 p-3 rounded-xl border border-slate-600 shadow-lg">
                <i class="fa-solid fa-wallet"></i> Dompet
            </a>
            <a href="#" class="flex items-center gap-3 p-3 text-slate-400 hover:text-white transition"><i class="fa-solid fa-file-invoice-dollar"></i> Tagihan</a>
        </nav>
    </aside>

    <main class="flex-grow relative overflow-hidden flex flex-col items-center">
        <div class="absolute top-[-10%] left-1/2 -translate-x-1/2 w-[800px] h-[500px] bg-blue-900/30 blur-[120px] rounded-full -z-10"></div>

        <div class="text-center mt-12 mb-8">
            <p class="text-3xl tracking-widest mb-2">Total Saldo</p>
            <h1 class="text-6xl font-bold">Rp. 250.000,00</h1>
        </div>

        <div class="flex flex-col items-center mb-10">
            <i class="fa-solid fa-caret-down text-slate-500 mb-2"></i>
            <button class="bg-[#1e293b] p-6 rounded-3xl border border-slate-700 shadow-2xl hover:scale-110 transition-transform">
                <i class="fa-solid fa-wallet text-3xl"></i>
            </button>
            <p class="mt-2 font-bold uppercase tracking-widest text-sm">Isi Saldo</p>
        </div>

        <div class="bg-[#1e293b]/80 backdrop-blur-md w-[90%] max-w-5xl rounded-t-[50px] flex-grow p-10 border-t border-x border-slate-700">
            <div class="grid grid-cols-2 gap-12">
                
                <div>
                    <h2 class="text-3xl font-bold text-green-500 text-center mb-8">Uang Masuk</h2>
                    <div class="space-y-4 overflow-y-auto max-h-[400px] pr-2">
                        <div class="flex items-center gap-4">
                            <div class="bg-white p-4 rounded-2xl min-w-[100px] flex justify-center">
                                <img src="https://upload.wikimedia.org/wikipedia/commons/5/5c/Bank_Central_Asia.svg" alt="BCA" class="h-6">
                            </div>
                            <div class="bg-slate-200 text-black p-4 rounded-2xl flex-grow shadow-lg">
                                <p class="text-sm font-bold">Isi Saldo Dari BCA</p>
                                <p class="text-green-600 font-extrabold">+ 250.000</p>
                                <p class="text-xs text-slate-500 font-bold">2 / Maret / 2026</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-4">
                            <div class="bg-white p-4 rounded-2xl min-w-[100px] flex justify-center">
                                <span class="text-blue-900 font-black italic">BANK BRI</span>
                            </div>
                            <div class="bg-slate-200 text-black p-4 rounded-2xl flex-grow shadow-lg">
                                <p class="text-sm font-bold">Isi Saldo Dari BRI</p>
                                <p class="text-green-600 font-extrabold">+ 500.000</p>
                                <p class="text-xs text-slate-500 font-bold">2 / Maret / 2026</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div>
                    <h2 class="text-3xl font-bold text-red-500 text-center mb-8">Uang Keluar</h2>
                    <div class="space-y-4 overflow-y-auto max-h-[400px] pr-2">
                        <div class="flex items-center gap-4">
                            <div class="bg-slate-700 p-4 rounded-2xl min-w-[80px] flex justify-center text-blue-400 text-3xl">
                                <i class="fa-solid fa-file-invoice"></i>
                            </div>
                            <div class="bg-slate-200 text-black p-4 rounded-2xl flex-grow shadow-lg relative">
                                <p class="text-[11px] font-bold">Pelunasan SPP Bulan Februari</p>
                                <p class="text-red-600 font-extrabold">- 550.000</p>
                                <p class="text-[10px]">Status : <span class="text-orange-500 font-bold">Proses</span></p>
                            </div>
                        </div>
                        <div class="flex items-center gap-4">
                            <div class="bg-slate-700 p-4 rounded-2xl min-w-[80px] flex justify-center text-blue-400 text-3xl">
                                <i class="fa-solid fa-file-lines"></i>
                            </div>
                            <div class="bg-slate-200 text-black p-4 rounded-2xl flex-grow shadow-lg relative">
                                <p class="text-[11px] font-bold">Pelunasan Tagihan PKL Januari</p>
                                <p class="text-red-600 font-extrabold">- 500.000</p>
                                <p class="text-[10px]">Status : <span class="text-green-600 font-bold">Berhasil</span></p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </main>

</body>
</html>