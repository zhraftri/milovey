<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-bg-soft font-sans min-h-screen flex justify-center items-center p-4">
    <div class="w-full max-w-[400px] bg-bg-white p-10 rounded-[24px] border-2 border-border-custom flex flex-col items-center justify-center">
        <div class="text-center">
            <h1 class="text-[24px] font-bold text-text-dark mb-2">Daftar Akun</h1>
            <p class="text-[16px] text-text-light mb-10">Silakan lengkapi data untuk mendaftar</p>
        </div>
        <form action="/register" method="POST" class="w-full flex flex-col">
            @csrf
            <label for="name" class="text-[16px] text-text-dark mb-2 font-bold">Nama Lengkap</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" 
                class="p-[14px_18px] border-2 {{ $errors->has('name') ? 'border-error-custom' : 'border-border-custom' }} rounded-[12px] text-[16px] mb-3 text-text-light outline-hidden transition-all focus:border-primary focus:ring-2 focus:ring-primary-light" 
                placeholder="Masukkan nama lengkap" required>
            @error('name')
                <small class="text-error-custom text-[14px] mt-1 mb-2">{{ $message }}</small>
            @enderror

            <label for="email" class="text-[16px] text-text-dark mb-2 font-bold">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" 
                class="p-[14px_18px] border-2 {{ $errors->has('email') ? 'border-error-custom' : 'border-border-custom' }} rounded-[12px] text-[16px] mb-3 text-text-light outline-hidden transition-all focus:border-primary focus:ring-2 focus:ring-primary-light" 
                placeholder="Masukkan email" required>
            @error('email')
                <small class="text-error-custom text-[14px] mt-1 mb-2">{{ $message }}</small>
            @enderror

            <label for="nisn" class="text-[16px] text-text-dark mb-2 font-bold">NISN</label>
            <input type="text" maxlength="10" inputmode="numeric" id="nisn" name="nisn" value="{{ old('nisn') }}" 
                class="p-[14px_18px] border-2 {{ $errors->has('nisn') ? 'border-error-custom' : 'border-border-custom' }} rounded-[12px] text-[16px] mb-3 text-text-light outline-hidden transition-all focus:border-primary focus:ring-2 focus:ring-primary-light" 
                placeholder="Masukkan NISN" required>
            @error('nisn')
                <small class="text-error-custom text-[14px] mt-1 mb-2">{{ $message }}</small>
            @enderror

            <label for="password" class="text-[16px] text-text-dark mb-2 font-bold">Password</label>
            <input type="password" placeholder="Masukkan password" id="password" name="password" autocomplete="new-password" 
                class="p-[14px_18px] border-2 {{ $errors->has('password') ? 'border-error-custom' : 'border-border-custom' }} rounded-[12px] text-[16px] mb-3 text-text-light outline-hidden transition-all focus:border-primary focus:ring-2 focus:ring-primary-light" required>
            @error('password')
                <small class="text-error-custom text-[14px] mt-1 mb-2">{{ $message }}</small>
            @enderror

            <label for="password_confirmation" class="text-[16px] text-text-dark mb-2 font-bold">Konfirmasi Password</label>
            <input type="password" placeholder="Konfirmasi password" id="password_confirmation" name="password_confirmation" autocomplete="new-password" 
                class="p-[14px_18px] border-2 border-border-custom rounded-[12px] text-[16px] mb-6 text-text-light outline-hidden transition-all focus:border-primary focus:ring-2 focus:ring-primary-light" required>
            
            <button type="submit" class="p-[14px_18px] bg-primary text-bg-white rounded-[12px] text-[16px] font-bold cursor-pointer transition-all hover:bg-primary-light active:bg-primary-light">
                Daftar
            </button>
            <p class="text-[14px] text-text-light text-center mt-4">
                Sudah punya akun? <a href="/login-siswa" class="text-accent hover:text-primary-light transition-colors">Masuk di sini</a>
            </p>
        </form>
    </div>
</body>
</html>