<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - EDUFIN</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-[#0f172a] min-h-screen flex items-center justify-center p-4 font-sans">
    <div class="bg-[#1e293b] p-10 rounded-[45px] shadow-2xl w-full max-w-[450px] text-center border border-slate-700">
        <div class="mb-8">
            <img src="{{ asset('images/logooedufin.png') }}" alt="Logo" class="w-45 mx-auto mb-4">
            <h1 class="text-3xl font-bold tracking-[0.2em] text-white">EDUFIN</h1>
            
            @if(session('error'))
                <p class="text-red-500 font-medium mt-4 text-sm animate-pulse">
                    {{ session('error') }}
                </p>
            @endif
        </div>

        <form action="{{ route('login.post') }}" method="POST" class="space-y-5">
            @csrf
            <div class="relative">
                <span class="absolute inset-y-0 left-0 pl-5 flex items-center text-slate-400"><i class="fa-solid fa-user"></i></span>
                <input type="text" name="nisn" placeholder="NISN" required class="w-full pl-14 pr-5 py-4 bg-transparent border-2 border-slate-600 rounded-full text-white focus:outline-none focus:border-blue-500">
            </div>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 pl-5 flex items-center text-slate-400"><i class="fa-solid fa-lock"></i></span>
                <input type="password" name="password" id="password" placeholder="Password" required class="w-full pl-14 pr-14 py-4 bg-transparent border-2 border-slate-600 rounded-full text-white focus:outline-none focus:border-blue-500">
                <span class="absolute inset-y-0 right-0 pr-5 flex items-center text-slate-400 cursor-pointer" id="togglePw"><i class="fa-regular fa-eye-slash"></i></span>
            </div>
            <button type="submit" class="w-full bg-[#3b82f6] text-white font-bold py-4 rounded-full shadow-lg hover:bg-blue-600 transition-all text-xl">Login</button>
        </form>
    </div>
    <script>
        document.getElementById('togglePw').addEventListener('click', function() {
            const input = document.getElementById('password');
            const icon = this.querySelector('i');
            input.type = input.type === 'password' ? 'text' : 'password';
            icon.classList.toggle('fa-eye');
            icon.classList.toggle('fa-eye-slash');
        });
    </script>
</body>
</html>