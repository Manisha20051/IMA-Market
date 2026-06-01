<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seller Login - IMA MARKET</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
    <style>
        body { background: #070b14; color: #f1f5f9; font-family: 'Inter', sans-serif; }
        .form-input { background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); color: #f1f5f9; border-radius: 10px; padding: 0.875rem 1rem; width: 100%; transition: all 0.2s; }
        .form-input:focus { outline: none; border-color: #fbbf24; box-shadow: 0 0 0 2px rgba(251, 191, 36, 0.2); }
        .btn-primary { background: linear-gradient(135deg, #fbbf24, #f59e0b); color: #000; font-weight: 700; padding: 0.875rem 2rem; border-radius: 10px; width: 100%; border: none; cursor: pointer; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4" style="background: radial-gradient(ellipse at 20% 50%, rgba(251,191,36,0.08), transparent), #070b14;">
    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            <a href="{{ route('home') }}" class="font-display text-3xl font-bold text-white">IMA MARKET</a>
            <p class="text-amber-300 mt-2 text-sm">Seller Portal</p>
        </div>

        <div style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.08); backdrop-filter: blur(20px);" class="rounded-2xl p-8">
            <h1 class="text-2xl font-bold text-white mb-2">Seller Sign In</h1>
            <p class="text-gray-400 text-sm mb-6">Access your seller dashboard or continue application.</p>

            @if($errors->any())
            <div class="p-3 rounded-xl mb-4 bg-red-500/10 border border-red-500/30">
                @foreach($errors->all() as $error)
                <p class="text-red-400 text-sm">{{ $error }}</p>
                @endforeach
            </div>
            @endif

            <form action="{{ route('seller.login.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="text-gray-300 text-sm font-medium mb-1.5 block">Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="form-input" required autofocus>
                </div>
                <div>
                    <label class="text-gray-300 text-sm font-medium mb-1.5 block">Password</label>
                    <input type="password" name="password" class="form-input" required>
                </div>
                <div class="flex items-center gap-2">
                    <input type="checkbox" name="remember" id="remember" class="rounded">
                    <label for="remember" class="text-gray-400 text-sm cursor-pointer">Remember me</label>
                </div>

                <button type="submit" class="btn-primary">Enter Seller Portal</button>
            </form>

            <p class="text-center text-gray-400 text-sm mt-6">
                New seller? <a href="{{ route('seller.apply') }}" class="text-amber-300 hover:underline">Apply to open stall</a>
            </p>
        </div>
    </div>
</body>
</html>
