<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - IMA MARKET</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
    <style>
        body { background: #070b14; color: #f1f5f9; font-family: 'Inter', sans-serif; }
        .form-input { background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); color: #f1f5f9; border-radius: 10px; padding: 0.875rem 1rem; width: 100%; transition: all 0.2s; }
        .form-input:focus { outline: none; border-color: #00d4ff; }
        .form-input::placeholder { color: #64748b; }
        .btn-primary { background: linear-gradient(135deg, #00d4ff, #0066ff); color: #000; font-weight: 600; padding: 0.875rem 2rem; border-radius: 10px; width: 100%; border: none; cursor: pointer; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            <a href="{{ route('home') }}" class="font-display text-3xl font-bold">
                <span style="background: linear-gradient(135deg, #00d4ff, #0066ff); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">IMA</span>
                <span class="text-white"> MARKET</span>
            </a>
        </div>
        <div style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.08);" class="rounded-2xl p-8">
            <h1 class="text-2xl font-bold text-white mb-2">Reset Password</h1>
            <p class="text-gray-400 text-sm mb-6">Enter your email and we'll send you a reset link.</p>

            @if(session('status'))
            <div class="p-3 rounded-xl mb-4 bg-green-500/10 border border-green-500/30">
                <p class="text-green-400 text-sm">{{ session('status') }}</p>
            </div>
            @endif

            <form action="{{ route('password.email') }}" method="POST" class="space-y-4">
                @csrf
                <input type="email" name="email" placeholder="your@email.com" class="form-input" required>
                @error('email')<p class="text-red-400 text-xs">{{ $message }}</p>@enderror
                <button type="submit" class="btn-primary">Send Reset Link</button>
            </form>

            <p class="text-center text-gray-400 text-sm mt-4">
                <a href="{{ route('login') }}" class="text-cyan-400 hover:underline">← Back to Login</a>
            </p>
        </div>
    </div>
</body>
</html>
