<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Order Confirmed - {{ $order->order_number }}</title>
    <style>
        body { margin: 0; padding: 0; font-family: Arial, sans-serif; background: #0a0f1a; }
        .container { max-width: 600px; margin: 0 auto; padding: 40px 20px; }
        .header { text-align: center; padding: 40px; background: linear-gradient(135deg, #0d1529, #1e2a4a); border-radius: 20px 20px 0 0; }
        .logo { font-size: 28px; font-weight: bold; color: white; }
        .logo span { color: #00d4ff; }
        .body { background: #111827; padding: 40px; }
        .footer { background: #0d1117; padding: 30px; text-align: center; border-radius: 0 0 20px 20px; }
        h1 { color: #f1f5f9; font-size: 24px; }
        p { color: #94a3b8; line-height: 1.6; }
        .order-box { background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 12px; padding: 20px; margin: 20px 0; }
        .item { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid rgba(255,255,255,0.05); }
        .btn { display: inline-block; background: linear-gradient(135deg, #00d4ff, #0066ff); color: #000; font-weight: 700; padding: 12px 28px; border-radius: 8px; text-decoration: none; margin: 20px 0; }
        .total { font-size: 18px; font-weight: bold; color: #00d4ff; }
        .divider { height: 1px; background: rgba(255,255,255,0.08); margin: 15px 0; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <div class="logo">IMA <span>MARKET</span></div>
        <p style="color: #10b981; font-size: 18px; margin-top: 15px; font-weight: 600;">✓ Order Confirmed</p>
    </div>
    <div class="body">
        <h1>Hi {{ $order->user->name }},</h1>
        <p>Your order has been confirmed and we're getting it ready for you!</p>

        <div class="order-box">
            <p style="color: #94a3b8; font-size: 12px; margin: 0;">Order Number</p>
            <p style="color: #00d4ff; font-size: 20px; font-weight: bold; font-family: monospace; margin: 5px 0;">{{ $order->order_number }}</p>
            <div class="divider"></div>
            @foreach($order->items as $item)
            <div class="item">
                <span style="color: #e2e8f0;">{{ $item->product_name }} × {{ $item->quantity }}</span>
                <span style="color: #00d4ff; font-weight: 600;">₹{{ number_format($item->total) }}</span>
            </div>
            @endforeach
            <div style="margin-top: 15px;">
                <div class="item"><span style="color: #94a3b8;">Subtotal</span><span style="color: #e2e8f0;">₹{{ number_format($order->subtotal) }}</span></div>
                @if($order->discount_amount > 0)
                <div class="item"><span style="color: #94a3b8;">Discount</span><span style="color: #10b981;">-₹{{ number_format($order->discount_amount) }}</span></div>
                @endif
                <div class="item"><span style="color: #94a3b8;">Shipping</span><span style="color: {{ $order->shipping_amount == 0 ? '#10b981' : '#e2e8f0' }};">{{ $order->shipping_amount == 0 ? 'FREE' : '₹' . number_format($order->shipping_amount) }}</span></div>
                <div class="item" style="border: none;"><span style="color: #f1f5f9; font-size: 16px; font-weight: bold;">Total</span><span class="total">₹{{ number_format($order->total_amount) }}</span></div>
            </div>
        </div>

        @if($order->estimated_delivery)
        <p style="color: #10b981;">🚚 Estimated Delivery: <strong>{{ $order->estimated_delivery->format('D, d M Y') }}</strong></p>
        @endif

        <div style="text-align: center;">
            <a href="{{ config('app.url') }}/orders/{{ $order->order_number }}" class="btn">Track Your Order</a>
        </div>
    </div>
    <div class="footer">
        <p style="color: #475569; font-size: 12px;">Questions? Contact us at support@imamarket.com</p>
        <p style="color: #475569; font-size: 12px;">© {{ date('Y') }} IMA MARKET. All rights reserved.</p>
    </div>
</div>
</body>
</html>
