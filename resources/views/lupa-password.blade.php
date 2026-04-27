<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - EDUFIN</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-[#d1e9ff] min-h-screen flex items-center justify-center p-4">

    <div class="bg-white p-8 md:p-12 rounded-[45px] shadow-2xl w-full max-w-[500px] relative">
        
        <div class="text-center mb-10">
            <img src="{{ asset('images/logooedufin.png') }}" alt="Logo" class="w- m40x-auto mb-3">
            <h1 class="text-3xl font-extrabold tracking-widest text-black uppercase">EDUFIN</h1>
        </div>

        <form action="#" method="POST" class="space-y-6">
            @csrf
            <div class="relative group">
                <span class="absolute inset-y-0 left-0 pl-5 flex items-center text-gray-400">
                    <i class="fa-regular fa-user text-xl"></i>
                </span>
                <input type="email" placeholder="Masukkan Email Anda" 
                    class="w-full pl-14 pr-5 py-4 border-2 border-gray-200 rounded-full focus:outline-none focus:border-blue-400 transition-all text-gray-700">
            </div>

            <button type="submit" class="w-full bg-[#4a8cdb] text-white font-bold py-4 rounded-full shadow-lg hover:bg-blue-600 transition-all text-lg">
                Kirim
            </button>
        </form>

        <div class="mt-12">
            <a href="{{ route('login') }}" class="inline-block px-8 py-2 border-2 border-gray-300 rounded-full text-black font-bold hover:bg-gray-100 transition">
                Kembali
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    </div> <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        const forgotForm = document.querySelector('form');

        forgotForm.addEventListener('submit', function (e) {
            e.preventDefault(); // Menahan agar halaman tidak reload dulu

            Swal.fire({
                title: 'Berhasil!',
                text: 'Link untuk ubah password sudah terkirim ke email anda, silakan cek di box email anda.',
                icon: 'success',
                confirmButtonText: 'Oke',
                confirmButtonColor: '#4a8cdb',
                customClass: {
                    popup: 'rounded-[30px]', 
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    // Balik ke halaman login setelah klik Oke
                    window.location.href = "{{ route('login') }}";
                }
            });
        });
    </script>

</body> </html>

</body>
</html>