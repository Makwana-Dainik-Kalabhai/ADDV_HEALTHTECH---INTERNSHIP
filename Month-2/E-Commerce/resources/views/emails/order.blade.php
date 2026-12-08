{{-- resources/views/emails/order-confirmation.blade.php
     Expects $order with: user, address, payment, orderItems.product loaded. --}}
@php
use Illuminate\Support\Str;

$brand = 'Volt Kart';
$customer = $order->user->first_name ?? 'there';
$payment = $order->payment;
$method = strtolower($payment->payment_method ?? '');
$methodLabel = [
'cod' => 'Cash on Delivery', 'upi' => 'UPI', 'card' => 'Card',
'net_banking' => 'Net Banking', 'razorpay' => 'Razorpay (Online)',
][$method] ?? ucfirst(str_replace('_', ' ', $method));

$itemsTotal = $order->orderItems->sum('subtotal');
$extra = $order->total_amount - $itemsTotal;
$isCod = $method === 'cod' && $order->payment_status !== 'paid';
$imageUrl = fn($path) => !$path ? '' : (Str::startsWith($path, ['http://', 'https://', '//']) ? $path : asset($path));
@endphp
<!DOCTYPE html>
<html lang="en" xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="x-apple-disable-message-reformatting">
    <title>Order #{{ $order->order_number }} confirmed</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            width: 100% !important;
            background: #f1f5f9;
        }

        img {
            border: 0;
            outline: none;
            text-decoration: none;
            display: block;
        }

        a {
            color: #4f46e5;
        }

        @media only screen and (max-width: 620px) {
            .container {
                width: 100% !important;
            }

            .px {
                padding-left: 20px !important;
                padding-right: 20px !important;
            }

            .stack {
                display: block !important;
                width: 100% !important;
                box-sizing: border-box;
            }

            .stack-gap {
                padding-top: 12px !important;
            }

            .hide-sm {
                display: none !important;
            }
        }
    </style>
</head>

<body style="margin:0; padding:0; background:#f1f5f9; font-family:'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color:#1e293b;">

    {{-- Hidden preview text shown in the inbox list --}}
    <div style="display:none; max-height:0; overflow:hidden; opacity:0; color:transparent;">
        Thanks {{ $customer }}! Your order #{{ $order->order_number }} has been placed successfully.
    </div>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background:#f1f5f9;">
        <tr>
            <td align="center" style="padding:24px 12px;">

                <table role="presentation" class="container" width="600" cellpadding="0" cellspacing="0" border="0" style="width:600px; max-width:600px;">

                    {{-- Brand header --}}
                    <tr>
                        <td align="center" style="padding:8px 0 20px;">
                            <span style="font-size:26px; font-weight:800; color:#0f172a; letter-spacing:-0.5px;">
                                &#9889; {{ $brand }}
                            </span>
                        </td>
                    </tr>

                    {{-- Main card --}}
                    <tr>
                        <td style="background:#ffffff; border-radius:16px; overflow:hidden; border:1px solid #e2e8f0;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">

                                {{-- Hero --}}
                                <tr>
                                    <td align="center" class="px" style="background:#4f46e5; background-image:linear-gradient(135deg,#3730a3,#4f46e5 60%,#7c3aed); padding:36px 32px;">
                                        <table role="presentation" cellpadding="0" cellspacing="0" border="0" align="center">
                                            <tr>
                                                <td align="center" width="64" height="64" style="width:64px; height:64px; background:#10b981; border-radius:50%; color:#ffffff; font-size:34px; line-height:64px; font-weight:700;">&#10003;</td>
                                            </tr>
                                        </table>
                                        <h1 style="margin:18px 0 6px; font-size:26px; line-height:1.25; color:#ffffff; font-weight:800;">Order Placed Successfully!</h1>
                                        <p style="margin:0; font-size:15px; line-height:1.6; color:#e0e7ff;">Thank you for shopping with {{ $brand }}.</p>
                                    </td>
                                </tr>

                                {{-- Greeting --}}
                                <tr>
                                    <td class="px" style="padding:28px 32px 8px;">
                                        <p style="margin:0 0 10px; font-size:16px; font-weight:600;">Hi {{ $customer }},</p>
                                        <p style="margin:0; font-size:15px; line-height:1.7; color:#475569;">
                                            We've received your order and it's now being prepared. We'll email you again as soon as it ships.
                                        </p>
                                    </td>
                                </tr>

                                {{-- Order summary --}}
                                <tr>
                                    <td class="px" style="padding:20px 32px 8px;">
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background:#f8fafc; border:1px dashed #c7d2fe; border-radius:12px;">
                                            <tr>
                                                <td class="stack" width="50%" style="padding:16px 18px;">
                                                    <div style="font-size:11px; text-transform:uppercase; letter-spacing:1px; color:#64748b;">Order number</div>
                                                    <div style="font-size:16px; font-weight:700; margin-top:2px;">#{{ $order->order_number }}</div>
                                                </td>
                                                <td class="stack" width="50%" style="padding:16px 18px;">
                                                    <div style="font-size:11px; text-transform:uppercase; letter-spacing:1px; color:#64748b;">Order date</div>
                                                    <div style="font-size:16px; font-weight:700; margin-top:2px;">{{ optional($order->created_at)->format('d M Y') ?? now()->format('d M Y') }}</div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="stack" width="50%" style="padding:0 18px 16px;">
                                                    <div style="font-size:11px; text-transform:uppercase; letter-spacing:1px; color:#64748b;">Payment</div>
                                                    <div style="font-size:15px; font-weight:700; margin-top:2px;">{{ $methodLabel ?: '—' }}
                                                        <span style="font-size:12px; font-weight:700; color:{{ $order->payment_status === 'paid' ? '#047857' : '#b45309' }};">
                                                            ({{ ucfirst($order->payment_status) }})
                                                        </span>
                                                    </div>
                                                </td>
                                                <td class="stack" width="50%" style="padding:0 18px 16px;">
                                                    <div style="font-size:11px; text-transform:uppercase; letter-spacing:1px; color:#64748b;">Estimated delivery</div>
                                                    <div style="font-size:15px; font-weight:700; margin-top:2px;">{{ now()->addDays(4)->format('D, d M Y') }}</div>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>

                                {{-- Items --}}
                                <tr>
                                    <td class="px" style="padding:24px 32px 0;">
                                        <h2 style="margin:0 0 12px; font-size:17px; font-weight:700;">Your items</h2>
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                                            @foreach($order->orderItems as $item)
                                            <tr>
                                                <td width="72" valign="top" style="padding:12px 0; border-top:1px solid #e2e8f0;">
                                                    @if($item->product && $item->product->image)
                                                    <img src="{{ $imageUrl($item->product->image) }}" alt="{{ $item->product->name }}" width="64" height="64"
                                                        style="width:64px; height:64px; object-fit:cover; border-radius:10px; border:1px solid #e2e8f0; background:#f1f5f9;">
                                                    @endif
                                                </td>
                                                <td valign="top" style="padding:12px 10px; border-top:1px solid #e2e8f0;">
                                                    <div style="font-size:14px; font-weight:600; line-height:1.4;">{{ $item->product->name ?? 'Product' }}</div>
                                                    <div style="font-size:13px; color:#64748b; margin-top:3px;">Qty {{ $item->quantity }} × ₹{{ number_format($item->price, 2) }}</div>
                                                </td>
                                                <td align="right" valign="top" style="padding:12px 0; border-top:1px solid #e2e8f0; font-size:14px; font-weight:700; white-space:nowrap;">
                                                    ₹{{ number_format($item->subtotal, 2) }}
                                                </td>
                                            </tr>
                                            @endforeach
                                        </table>
                                    </td>
                                </tr>

                                {{-- Totals --}}
                                <tr>
                                    <td class="px" style="padding:4px 32px 8px;">
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border-top:1px solid #e2e8f0;">
                                            <tr>
                                                <td style="padding:12px 0 4px; font-size:14px; color:#64748b;">Items subtotal</td>
                                                <td align="right" style="padding:12px 0 4px; font-size:14px;">₹{{ number_format($itemsTotal, 2) }}</td>
                                            </tr>
                                            @if($extra > 0)
                                            <tr>
                                                <td style="padding:4px 0; font-size:14px; color:#64748b;">Delivery &amp; other charges</td>
                                                <td align="right" style="padding:4px 0; font-size:14px;">₹{{ number_format($extra, 2) }}</td>
                                            </tr>
                                            @endif
                                            <tr>
                                                <td style="padding:12px 0 0; font-size:17px; font-weight:800;">Order total</td>
                                                <td align="right" style="padding:12px 0 0; font-size:20px; font-weight:800; color:#4f46e5;">₹{{ number_format($order->total_amount, 2) }}</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>

                                @if($isCod)
                                <tr>
                                    <td class="px" style="padding:12px 32px 0;">
                                        <div style="background:#fffbeb; border:1px solid #fde68a; border-radius:10px; padding:12px 16px; font-size:14px; color:#92400e;">
                                            &#128181; Please keep <strong>₹{{ number_format($order->total_amount, 2) }}</strong> ready to pay in cash on delivery.
                                        </div>
                                    </td>
                                </tr>
                                @endif

                                {{-- Delivery address --}}
                                @if($order->address)
                                <tr>
                                    <td class="px" style="padding:24px 32px 0;">
                                        <h2 style="margin:0 0 10px; font-size:17px; font-weight:700;">Delivering to</h2>
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px;">
                                            <tr>
                                                <td style="padding:16px 18px; font-size:14px; line-height:1.7; color:#475569;">
                                                    <strong style="color:#1e293b; font-size:15px;">{{ $order->address->full_name }}</strong>
                                                    <span style="display:inline-block; margin-left:6px; padding:2px 10px; font-size:11px; font-weight:700; color:#4f46e5; background:#eef2ff; border-radius:20px;">{{ ucfirst($order->address->address_type) }}</span><br>
                                                    {{ $order->address->address }}<br>
                                                    {{ $order->address->city }}, {{ $order->address->state }} – {{ $order->address->pincode }}<br>
                                                    &#9742; {{ $order->address->phone }}
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                @endif

                                {{-- CTA --}}
                                <tr>
                                    <td align="center" class="px" style="padding:30px 32px 10px;">
                                        <a href="{{ url('/orders') }}"
                                            style="display:inline-block; padding:14px 34px; font-size:15px; font-weight:700; color:#ffffff; text-decoration:none; background:#4f46e5; border-radius:50px;">
                                            View My Order
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td align="center" class="px" style="padding:6px 32px 32px;">
                                        <p style="margin:0; font-size:13px; line-height:1.6; color:#64748b;">
                                            Questions about your order? Just reply to this email or visit our
                                            <a href="{{ url('/contact') }}" style="color:#4f46e5; font-weight:600; text-decoration:none;">Contact page</a>.
                                        </p>
                                    </td>
                                </tr>

                            </table>
                        </td>
                    </tr>

                    {{-- Footer --}}
                    <tr>
                        <td align="center" style="padding:24px 16px 8px;">
                            <p style="margin:0 0 6px; font-size:13px; color:#64748b;">
                                <a href="{{ url('/shop') }}" style="color:#64748b; text-decoration:none;">Shop</a> &nbsp;·&nbsp;
                                <a href="{{ url('/orders') }}" style="color:#64748b; text-decoration:none;">My Orders</a> &nbsp;·&nbsp;
                                <a href="{{ url('/contact') }}" style="color:#64748b; text-decoration:none;">Support</a>
                            </p>
                            <p style="margin:0; font-size:12px; line-height:1.6; color:#94a3b8;">
                                21 Tech Park Road, Andheri East, Mumbai 400093<br>
                                &copy; {{ date('Y') }} {{ $brand }}. All rights reserved.
                            </p>
                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>
</body>

</html>