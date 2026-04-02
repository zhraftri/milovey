<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Siswa</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-bg-soft font-sans min-h-screen flex justify-center items-center p-4">
    <div class="w-full max-w-[340px] bg-bg-white p-10 rounded-[24px] border-2 border-border-custom flex flex-col items-center justify-center">
        <div class="text-center">
            <h1 class="text-[24px] font-bold text-text-dark mb-2">Welcome Back!</h1>
            <p class="text-[16px] text-text-light mb-10">Please sign in to continue.</p>
        </div>
        <form action="/login-siswa" method="POST" class="w-full flex flex-col">
            @csrf
            <label for="login" class="text-[16px] text-text-dark mb-2 font-bold">Email / NISN</label>
            <input type="text" value="{{ old('login') }}" 
                class="p-[14px_18px] border-2 {{ $errors->has('login') ? 'border-error-custom' : 'border-border-custom' }} rounded-[12px] text-[16px] mb-3 text-text-light outline-hidden transition-all focus:border-primary focus:ring-2 focus:ring-primary-light" 
                placeholder="Enter your email or NISN" name="login" required>
            @error('login')
                <small class="text-error-custom text-[14px] mt-1 mb-2">{{ $message }}</small>
            @enderror

            <label for="password" class="text-[16px] text-text-dark mb-2 font-bold">Password</label>
            <input type="password" value="{{ old('password') }}" 
                class="p-[14px_18px] border-2 {{ $errors->has('password') ? 'border-error-custom' : 'border-border-custom' }} rounded-[12px] text-[16px] mb-3 text-text-light outline-hidden transition-all focus:border-primary focus:ring-2 focus:ring-primary-light" 
                placeholder="Enter your password" id="password" name="password" required>
            @error('password')
                <small class="text-error-custom text-[14px] mt-1 mb-2">{{ $message }}</small>
            @enderror

            <a id="fp" href="#" class="text-[14px] text-accent no-underline self-end mb-6 hover:text-primary-light">Forgot Password?</a>
            
            <button type="submit" class="p-[14px_18px] bg-primary text-bg-white rounded-[12px] text-[16px] font-bold cursor-pointer transition-all hover:bg-primary-light active:bg-primary-light">
                Login
            </button>
            <p class="text-[14px] text-text-light text-center mt-4">
                Don't have an account? <a href="/register" class="text-accent hover:text-primary-light transition-colors">Register here</a>
            </p>
        </form>
    </div>
</body>
</html>