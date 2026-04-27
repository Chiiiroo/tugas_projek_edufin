<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - EDUFIN</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-[#0f172a] text-white font-sans min-h-screen flex">

    <aside class="w-64 bg-[#1e293b] flex flex-col p-6 border-r border-slate-700">
        <div class="flex items-center gap-2 mb-10">
             <img src="{{ asset('images/logooedufin.png') }}" alt="Logo" class="w-16">
             <span class="text-xl font-bold tracking-widest uppercase text-white">EDUFIN</span>
        </div>

        <nav class="flex-grow space-y-4">
            <p class="text-slate-400 text-[10px] uppercase font-bold tracking-widest">Menu</p>
            <a href="#" class="flex items-center gap-3 bg-slate-700/50 p-3 rounded-xl border border-slate-600 shadow-lg">
                <i class="fa-solid fa-house"></i> Dashboard
            </a>
            <a href="{{ route('dompet') }}" class="flex items-center gap-3 p-3 text-slate-400 hover:text-white transition">
    <i class="fa-solid fa-wallet"></i> Dompet
</a>
            <a href="#" class="flex items-center gap-3 p-3 text-slate-400 hover:text-white transition"><i class="fa-solid fa-file-invoice-dollar"></i> Tagihan</a>
            <a href="#" class="flex items-center gap-3 p-3 text-slate-400 hover:text-white transition"><i class="fa-solid fa-headset"></i> Customer Service</a>
            <a href="#" class="flex items-center gap-3 p-3 text-slate-400 hover:text-white transition"><i class="fa-solid fa-heart"></i> Donasi</a>
        </nav>
    </aside>

    <main class="flex-grow p-8 grid grid-cols-12 gap-8">
        
        <div class="col-span-8 space-y-8">
            <div>
                <h2 class="text-2xl font-bold mb-6">Dompet Kamu</h2>
                
                <div class="bg-gradient-to-r from-blue-600 to-indigo-800 rounded-[40px] p-8 shadow-2xl relative overflow-hidden">
                    <div class="flex justify-between items-start mb-10">
                        <div class="flex gap-2">
                            <div class="w-10 h-10 bg-white/20 rounded-full"></div>
                            <div class="w-10 h-10 bg-white/10 rounded-full -ml-6"></div>
                        </div>
                        
                        <div class="flex items-center gap-3 bg-white/10 py-2 px-4 rounded-full border border-white/20">
                            <p id="noRekening" class="text-2xl tracking-[0.2em] font-mono">629839029182</p>
                            <button onclick="copyToClipboard()" class="hover:text-blue-300 transition-colors" title="Salin Rekening">
                                <i class="fa-regular fa-copy text-xl"></i>
                            </button>
                        </div>
                    </div>

                    <p class="text-xl mb-2 opacity-80">Total Saldo</p>
<div class="flex items-center gap-4">
    <h3 id="saldoTeks" class="text-4xl font-bold">Rp. 250.000</h3>
    
    <button onclick="toggleSaldo()" class="focus:outline-none">
        <i id="eyeIcon" class="fa-regular fa-eye-slash opacity-60 cursor-pointer hover:opacity-100 transition-opacity"></i>
    </button>
</div>
                </div>
            </div>

            <div>
                <h2 class="text-2xl font-bold mb-6">Pemberitahuan Tagihan</h2>
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-slate-800 p-5 rounded-2xl flex items-center gap-4 border border-slate-700">
                        <div class="bg-green-600/20 p-4 rounded-xl text-green-500 text-xl"><i class="fa-solid fa-file-invoice"></i></div>
                        <div class="flex-grow">
                            <div class="flex justify-between mb-1">
                                <span class="bg-green-600 text-[10px] px-2 py-0.5 rounded font-bold uppercase">Tagihan SPP</span>
                                <span class="text-green-400 text-xs font-bold">Febuari</span>
                            </div>
                            <p class="text-[10px] text-slate-400 italic">Telah Dibayar 31 / 3 / 2026</p>
                        </div>
                    </div>
                    <div class="bg-slate-800 p-5 rounded-2xl flex items-center gap-4 border border-slate-700">
                        <div class="bg-red-600/20 p-4 rounded-xl text-red-500 text-xl"><i class="fa-solid fa-shirt"></i></div>
                        <div class="flex-grow">
                            <div class="flex justify-between mb-1">
                                <span class="bg-red-600 text-[10px] px-2 py-0.5 rounded font-bold uppercase">Tagihan Seragam</span>
                                <span class="text-red-400 text-xs font-bold">Juni</span>
                            </div>
                            <p class="text-[11px] font-bold">Jatuh Tempo 30 / 6 / 2026</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-span-4">
            <h2 class="text-2xl font-bold mb-6">Biodata Kamu</h2>
            <div class="bg-slate-800 rounded-[40px] overflow-hidden border border-slate-700 shadow-xl text-center pb-10">
                <div class="h-28 bg-gradient-to-b from-blue-900 to-slate-800"></div>
                <div class="w-32 h-32 bg-slate-700 rounded-full mx-auto -mt-16 border-4 border-slate-800 flex items-center justify-center mb-6">
                    <i class="fa-solid fa-user text-5xl"></i>
                </div>
                <h3 class="text-2xl font-bold">Fernanda Ichiro</h3>
                <p class="text-slate-400 text-sm mb-8 italic">ichitogastiannn@student.ub.ac.id</p>
                
                <div class="px-8 space-y-4">
                    <div class="border-t border-slate-700 pt-6">
                        <p class="text-sm font-bold uppercase tracking-wider">SMK Putra Indonesia Malang</p>
                        <p class="text-slate-400 text-xs">Kelas TKI B / Kimia Industri</p>
                    </div>
                   <div class="border-t border-slate-700 pt-6">
    <p class="text-[10px] text-slate-500 uppercase font-bold tracking-[0.2em] mb-2">NISN</p>
    <div class="flex justify-center items-center gap-3">
        <p id="noNisn" class="text-xl font-mono tracking-widest">0091913711</p>
        
        <button onclick="copyNisn()" class="hover:text-blue-300 transition-colors" title="Salin NISN">
            <i class="fa-regular fa-copy text-lg opacity-60"></i>
        </button>
    </div>
</div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // --- FITUR SALIN REKENING ---
        function copyToClipboard() {
            const text = document.getElementById('noRekening').innerText;
            navigator.clipboard.writeText(text).then(() => {
                const Toast = Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 2000,
                    timerProgressBar: true
                });
                Toast.fire({
                    icon: 'success',
                    title: 'Rekening disalin!'
                });
            });
        }

        // --- FITUR HIDE SALDO ---
        let saldoVisible = true;
        const saldoAsli = "Rp. 250.000";
        const saldoHidden = "Rp. •••••••";

        function toggleSaldo() {
            const saldoElement = document.getElementById('saldoTeks');
            const eyeIcon = document.getElementById('eyeIcon');

            if (saldoVisible) {
                // Sembunyikan: Ubah jadi titik-titik
                saldoElement.innerText = saldoHidden;
                // Ganti ikon ke mata terbuka (untuk klik selanjutnya)
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
                saldoVisible = false;
            } else {
                // Tampilkan: Balik ke angka asli
                saldoElement.innerText = saldoAsli;
                // Ganti ikon ke mata tertutup (coret)
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
                saldoVisible = true;
            }
        }

        // --- FITUR SALIN NISN ---
function copyNisn() {
    const text = document.getElementById('noNisn').innerText;
    navigator.clipboard.writeText(text).then(() => {
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 2000,
            timerProgressBar: true
        });
        Toast.fire({
            icon: 'success',
            title: 'NISN berhasil disalin!'
        });
    });
}
    </script>
</body>
</html>