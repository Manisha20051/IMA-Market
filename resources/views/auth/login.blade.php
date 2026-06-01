<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In - IMA MARKET</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
    <style>
        body { background: #070b14; color: #f1f5f9; font-family: 'Inter', sans-serif; }
        .form-input { background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); color: #f1f5f9; border-radius: 10px; padding: 0.875rem 1rem; width: 100%; transition: all 0.2s; }
        .form-input:focus { outline: none; border-color: #00d4ff; box-shadow: 0 0 0 2px rgba(0, 212, 255, 0.15); }
        .form-input::placeholder { color: #64748b; }
        .btn-primary { background: linear-gradient(135deg, #00d4ff, #0066ff); color: #000; font-weight: 600; padding: 0.875rem 2rem; border-radius: 10px; width: 100%; border: none; cursor: pointer; transition: all 0.3s; font-size: 1rem; }
        .btn-primary:hover { transform: translateY(-1px); box-shadow: 0 8px 25px rgba(0, 212, 255, 0.4); }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4" style="background: radial-gradient(ellipse at 20% 50%, rgba(0,100,200,0.1), transparent), radial-gradient(ellipse at 80% 20%, rgba(0,212,255,0.05), transparent), #070b14;">

    <div class="w-full max-w-md">
        <!-- Logo -->
        <div class="text-center mb-8">
            <a href="{{ route('home') }}" class="font-display text-3xl font-bold">
                <span style="background: linear-gradient(135deg, #00d4ff, #0066ff); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">IMA</span>
                <span class="text-white"> MARKET</span>
            </a>
            <p class="text-gray-400 mt-2 text-sm">Welcome back</p>
        </div>

        <div style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.08); backdrop-filter: blur(20px);" class="rounded-2xl p-8">
            <h1 class="text-2xl font-bold text-white mb-6">Sign In</h1>

            @if(!empty($sellerIntent))
            <div class="mb-4 rounded-xl border border-amber-500/30 bg-amber-500/10 p-3 text-center">
                <p class="text-amber-200 text-sm">Seller login — after sign in you can open or continue your stall application.</p>
                <a href="{{ url('/seller/apply') }}" class="text-amber-300 text-xs mt-2 inline-block hover:underline">New seller? Register here</a>
            </div>
            @endif

            @if($errors->any())
            <div class="p-3 rounded-xl mb-4 bg-red-500/10 border border-red-500/30">
                @foreach($errors->all() as $error)
                <p class="text-red-400 text-sm">{{ $error }}</p>
                @endforeach
            </div>
            @endif

            @if(session('status'))
            <div class="p-3 rounded-xl mb-4 bg-green-500/10 border border-green-500/30">
                <p class="text-green-400 text-sm">{{ session('status') }}</p>
            </div>
            @endif

            <form action="{{ route('login', !empty($sellerIntent) ? ['intent' => 'seller'] : []) }}" method="POST" class="space-y-4">
                @csrf
                @if(!empty($sellerIntent))
                <input type="hidden" name="intent" value="seller">
                @endif
                <div>
                    <label class="text-gray-300 text-sm font-medium mb-1.5 block">Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="form-input" placeholder="your@email.com" required autofocus>
                </div>
                <div>
                    <div class="flex justify-between items-center mb-1.5">
                        <label class="text-gray-300 text-sm font-medium">Password</label>
                        <a href="{{ route('password.request') }}" class="text-cyan-400 text-xs hover:underline">Forgot password?</a>
                    </div>
                    <input type="password" name="password" class="form-input" placeholder="••••••••" required>
                </div>
                <div class="flex items-center gap-2">
                    <input type="checkbox" name="remember" id="remember" class="rounded">
                    <label for="remember" class="text-gray-400 text-sm cursor-pointer">Remember me for 30 days</label>
                </div>

                <button type="submit" class="btn-primary mt-2">Sign In</button>
            </form>

            <p class="text-center text-gray-400 text-sm mt-6">
                Don't have an account? <a href="{{ route('register') }}" class="text-cyan-400 hover:underline">Create one</a>
            </p>
        </div>
    </div>
</body>
</html>
