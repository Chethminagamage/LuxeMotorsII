@props(['status'])

@php
// Handle both string status and array/object status from OrderResource
$statusValue = is_array($status) ? ($status['value'] ?? $status) : $status;
$statusLabel = is_array($status) ? ($status['label'] ?? ucfirst($statusValue)) : ucfirst($statusValue);

$statusConfig = [
    'pending' => [
        'class' => 'bg-yellow-100 text-yellow-800',
        'label' => 'Pending'
    ],
    'processing' => [
        'class' => 'bg-blue-100 text-blue-800',
        'label' => 'Processing'
    ],
    'shipped' => [
        'class' => 'bg-indigo-100 text-indigo-800',
        'label' => 'Shipped'
    ],
    'delivered' => [
        'class' => 'bg-green-100 text-green-800',
        'label' => 'Delivered'
    ],
    'completed' => [
        'class' => 'bg-green-100 text-green-800',
        'label' => 'Completed'
    ],
    'cancelled' => [
        'class' => 'bg-red-100 text-red-800',
        'label' => 'Cancelled'
    ],
    'refunded' => [
        'class' => 'bg-gray-100 text-gray-800',
        'label' => 'Refunded'
    ]
];

$config = $statusConfig[$statusValue] ?? [
    'class' => 'bg-gray-100 text-gray-800',
    'label' => $statusLabel
];
@endphp

<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $config['class'] }}">
    {{ $config['label'] }}
</span>