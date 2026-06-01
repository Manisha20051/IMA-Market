<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account - IMA MARKET</title>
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
<body class="min-h-screen flex items-center justify-center p-4" style="background: radial-gradient(ellipse at 80% 50%, rgba(0,100,200,0.1), transparent), #070b14;">

    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            <a href="{{ route('home') }}" class="font-display text-3xl font-bold">
                <span style="background: linear-gradient(135deg, #00d4ff, #0066ff); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">IMA</span>
                <span class="text-white"> MARKET</span>
            </a>
            <p class="text-gray-400 mt-2 text-sm">Join millions of shoppers</p>
        </div>

        <div style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.08); backdrop-filter: blur(20px);" class="rounded-2xl p-8">
            <h1 class="text-2xl font-bold text-white mb-6">Create Account</h1>

            @if($errors->any())
            <div class="p-3 rounded-xl mb-4 bg-red-500/10 border border-red-500/30">
                @foreach($errors->all() as $error)
                <p class="text-red-400 text-sm">{{ $error }}</p>
                @endforeach
            </div>
            @endif

            <form action="{{ route('register') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="text-gray-300 text-sm font-medium mb-1.5 block">Full Name</label>
                    <input type="text" name="name" value="{{ old('name') }}" class="form-input" placeholder="John Doe" required autofocus>
                </div>
                <div>
                    <label class="text-gray-300 text-sm font-medium mb-1.5 block">Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="form-input" placeholder="your@email.com" required>
                </div>
                <div>
                    <label class="text-gray-300 text-sm font-medium mb-1.5 block">Phone (optional)</label>
                    <input type="tel" name="phone" value="{{ old('phone') }}" class="form-input" placeholder="+91 98765 43210">
                </div>
                <div>
                    <label class="text-gray-300 text-sm font-medium mb-1.5 block">Password</label>
                    <input type="password" name="password" class="form-input" placeholder="Min. 8 characters" required>
                </div>
                <div>
                    <label class="text-gray-300 text-sm font-medium mb-1.5 block">Confirm Password</label>
                    <input type="password" name="password_confirmation" class="form-input" placeholder="Repeat password" required>
                </div>

                <button type="submit" class="btn-primary mt-2">Create Account</button>
            </form>

            <p class="text-center text-gray-400 text-sm mt-6">
                Already have an account? <a href="{{ route('login') }}" class="text-cyan-400 hover:underline">Sign In</a>
            </p>
        </div>
    </div>
</body>
</html>
