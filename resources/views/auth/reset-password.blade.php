<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - IMA MARKET</title>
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
            <h1 class="text-2xl font-bold text-white mb-6">Set New Password</h1>

            <form action="{{ route('password.store') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="token" value="{{ $request->route('token') }}">
                <input type="email" name="email" value="{{ old('email', $request->email) }}" class="form-input" placeholder="Email" required>
                <input type="password" name="password" class="form-input" placeholder="New Password" required>
                <input type="password" name="password_confirmation" class="form-input" placeholder="Confirm Password" required>
                @if($errors->any())
                <p class="text-red-400 text-sm">{{ $errors->first() }}</p>
                @endif
                <button type="submit" class="btn-primary">Reset Password</button>
            </form>
        </div>
    </div>
</body>
</html>
