<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-bg-soft font-sans min-h-screen flex justify-center items-center p-4">
    <div class="w-full max-w-[340px] bg-bg-white p-10 rounded-[24px] border-2 border-border-custom flex flex-col items-center justify-center">
        <div class="text-center">
            <h1 class="text-[24px] font-bold text-text-dark mb-2">Login</h1>
            <p class="text-[16px] text-text-light mb-10">Login khusus staff SIPERPUS</p>
        </div>
        <form action="/login-admin" method="POST" class="w-full flex flex-col">
            @csrf
            <label for="username" class="text-[16px] text-text-dark mb-2 font-bold">Username</label>
            <input type="text" name="username" value="{{ old('username') }}" 
                class="p-[14px_18px] border-2 {{ $errors->has('username') ? 'border-error-custom' : 'border-border-custom' }} rounded-[12px] text-[16px] mb-3 text-text-light outline-hidden transition-all focus:border-primary focus:ring-2 focus:ring-primary-light" 
                placeholder="Masukkan Username" required>

            <label for="password" class="text-[16px] text-text-dark mb-2 font-bold">Password</label>
            <input type="password" name="password" value="{{ old('password') }}" 
                class="p-[14px_18px] border-2 {{ $errors->has('password') ? 'border-error-custom' : 'border-border-custom' }} rounded-[12px] text-[16px] mb-3 text-text-light outline-hidden transition-all focus:border-primary focus:ring-2 focus:ring-primary-light" 
                placeholder="Masukkan Password" required>

            <p class="text-[16px] text-text-light mb-6 text-center leading-relaxed">
                Login khusus staff SIPERPUS, jika anda bukan staff silahkan login melalui <a href="/login-siswa" class="text-accent hover:text-primary-light transition-colors">halaman login khusus siswa.</a>
            </p>
            
            <button type="submit" class="p-[14px_18px] bg-primary text-bg-white rounded-[12px] text-[16px] font-bold cursor-pointer transition-all hover:bg-primary-light active:bg-primary-light">
                Login
            </button>
        </form>
    </div>
</body>
</html>