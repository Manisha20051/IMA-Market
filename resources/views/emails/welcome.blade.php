<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Welcome to IMA MARKET</title>
    <style>
        body { margin: 0; padding: 0; font-family: 'Inter', Arial, sans-serif; background: #0a0f1a; }
        .container { max-width: 600px; margin: 0 auto; padding: 40px 20px; }
        .header { text-align: center; padding: 40px; background: linear-gradient(135deg, #0d1529, #1e2a4a); border-radius: 20px 20px 0 0; }
        .logo { font-size: 32px; font-weight: bold; }
        .logo span { color: #00d4ff; }
        .body { background: #111827; padding: 40px; }
        .footer { background: #0d1117; padding: 30px; text-align: center; border-radius: 0 0 20px 20px; }
        h1 { color: #f1f5f9; font-size: 28px; margin: 20px 0; }
        p { color: #94a3b8; line-height: 1.7; margin: 10px 0; }
        .btn { display: inline-block; background: linear-gradient(135deg, #00d4ff, #0066ff); color: #000; font-weight: 600; padding: 14px 32px; border-radius: 10px; text-decoration: none; font-size: 16px; margin: 20px 0; }
        .divider { height: 1px; background: rgba(255,255,255,0.08); margin: 20px 0; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <div class="logo">IMA <span>MARKET</span></div>
        <p style="color: #64748b; margin: 10px 0 0; font-size: 14px;">Premium Fashion & Lifestyle</p>
    </div>
    <div class="body">
        <h1>Welcome, {{ $user->name }}! 🎉</h1>
        <p>Thank you for joining IMA MARKET — India's premium fashion and lifestyle marketplace. We're thrilled to have you with us!</p>
        <p>Your account has been successfully created. Start exploring 500+ premium products from top brands.</p>

        <div class="divider"></div>

        <p><strong style="color: #f1f5f9;">What's waiting for you:</strong></p>
        <p>✨ 500+ premium fashion products</p>
        <p>🚚 Free delivery on orders above ₹499</p>
        <p>🔄 Easy 7-day returns</p>
        <p>💎 Exclusive member offers</p>

        <div style="text-align: center; margin: 30px 0;">
            <a href="{{ config('app.url') }}" class="btn">Start Shopping Now</a>
        </div>
    </div>
    <div class="footer">
        <p style="color: #475569; font-size: 12px;">© {{ date('Y') }} IMA MARKET. All rights reserved.</p>
        <p style="color: #475569; font-size: 12px;">India's Premium Fashion & Lifestyle Marketplace</p>
    </div>
</div>
</body>
</html>
