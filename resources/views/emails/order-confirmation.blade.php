<x-mail::message>
# Order Confirmed! 🎉

Hi {{ $order->shippingAddress->first_name ?? 'Valued Customer' }},

Thank you for your order with LuxeMotors! We're excited to help you get your dream luxury vehicle.

## Order Details
- **Order Number:** #{{ $order->id }}
- **Order Date:** {{ $order->order_date->format('M j, Y') }}
- **Total Amount:** ${{ number_format($order->total, 0) }}

## Items Ordered
@foreach($order->items as $item)
- {{ $item->product_snapshot['year'] ?? '' }} {{ $item->product_snapshot['brand'] ?? '' }} {{ $item->product_snapshot['model'] ?? '' }}
  - Quantity: {{ $item->qty }}
  - Price: ${{ number_format($item->unit_price, 0) }}
@endforeach

## What's Next?
- Our team will contact you within 24 hours to arrange delivery
- You can track your order status in your account dashboard
- Payment arrangements will be discussed during delivery coordination

<x-mail::button :url="route('checkout.success', $order->id)">
View Order Details
</x-mail::button>

If you have any questions, please don't hesitate to contact us at info@luxemotors.com or call +1 (555) 123-4567.

Thanks for choosing LuxeMotors!<br>
The LuxeMotors Team
</x-mail::message>
