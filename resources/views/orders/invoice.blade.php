<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Invoice - {{ $order->order_number }}</title>
    <style>
        body { font-family: Arial, sans-serif; color: #333; max-width: 800px; margin: 0 auto; padding: 20px; }
        .header { display: flex; justify-content: space-between; margin-bottom: 30px; }
        .logo { font-size: 28px; font-weight: bold; color: #000; }
        .logo span { color: #0066ff; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background: #f5f5f5; padding: 10px; text-align: left; }
        td { padding: 8px 10px; border-bottom: 1px solid #eee; }
        .total-row td { font-weight: bold; font-size: 1.1em; }
        .badge { background: #e0f2fe; color: #0277bd; padding: 3px 10px; border-radius: 20px; font-size: 12px; }
        @media print { body { padding: 0; } .no-print { display: none; } }
    </style>
</head>
<body>
    <div class="header">
        <div>
            <div class="logo">IMA <span>MARKET</span></div>
            <p style="color: #666; margin: 5px 0;">India's Premium Fashion & Lifestyle Marketplace</p>
        </div>
        <div style="text-align: right;">
            <h2>INVOICE</h2>
            <p>{{ $order->order_number }}</p>
            <p style="color: #666;">{{ $order->created_at->format('d M Y') }}</p>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
        <div>
            <h4>Billed To:</h4>
            <p><strong>{{ $order->user->name }}</strong></p>
            <p>{{ $order->user->email }}</p>
            @php $addr = $order->shipping_address; @endphp
            <p>{{ $addr['address_line1'] ?? '' }}</p>
            <p>{{ $addr['city'] ?? '' }}, {{ $addr['state'] ?? '' }} {{ $addr['pincode'] ?? '' }}</p>
        </div>
        <div>
            <h4>Order Details:</h4>
            <p><strong>Order:</strong> {{ $order->order_number }}</p>
            <p><strong>Date:</strong> {{ $order->created_at->format('d M Y') }}</p>
            <p><strong>Status:</strong> <span class="badge">{{ $order->status_label }}</span></p>
            <p><strong>Payment:</strong> {{ strtoupper($order->payment_method) }}</p>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Product</th>
                <th>Qty</th>
                <th>Price</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $i => $item)
            <tr>
                <td>{{ $i+1 }}</td>
                <td>
                    <strong>{{ $item->product_name }}</strong>
                    @if($item->brand_name) <br><small>{{ $item->brand_name }}</small> @endif
                    @if($item->size) <br><small>Size: {{ $item->size }}</small> @endif
                </td>
                <td>{{ $item->quantity }}</td>
                <td>₹{{ number_format($item->sale_price ?? $item->price) }}</td>
                <td>₹{{ number_format($item->total) }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr><td colspan="4">Subtotal</td><td>₹{{ number_format($order->subtotal) }}</td></tr>
            @if($order->discount_amount > 0)
            <tr><td colspan="4" style="color: green;">Discount</td><td style="color: green;">-₹{{ number_format($order->discount_amount) }}</td></tr>
            @endif
            <tr><td colspan="4">Shipping</td><td>{{ $order->shipping_amount == 0 ? 'FREE' : '₹' . number_format($order->shipping_amount) }}</td></tr>
            <tr><td colspan="4">Tax (GST 18%)</td><td>₹{{ number_format($order->tax_amount) }}</td></tr>
            <tr class="total-row"><td colspan="4"><strong>Grand Total</strong></td><td><strong>₹{{ number_format($order->total_amount) }}</strong></td></tr>
        </tfoot>
    </table>

    <div style="margin-top: 40px; text-align: center; color: #666; font-size: 12px;">
        <p>Thank you for shopping with IMA MARKET!</p>
        <p>For support: support@imamarket.com</p>
    </div>

    <div class="no-print" style="margin-top: 20px; text-align: center;">
        <button onclick="window.print()" style="padding: 10px 30px; background: #0066ff; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px;">Print / Download PDF</button>
    </div>
</body>
</html>
