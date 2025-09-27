@props([
    'title',
    'value',
    'icon' => 'chart-bar',
    'color' => 'blue',
    'change' => null
])

@php
$colorClasses = [
    'blue' => 'bg-blue-100 text-blue-600',
    'green' => 'bg-green-100 text-green-600',
    'yellow' => 'bg-yellow-100 text-yellow-600',
    'purple' => 'bg-purple-100 text-purple-600',
    'red' => 'bg-red-100 text-red-600',
];

$iconPaths = [
    'shopping-bag' => 'M16 11V7a4 4 0 00-8 0v4M5 9h14l-1 12H6L5 9z',
    'users' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a4 4 0 11-8 0 4 4 0 018 0z',
    'cube' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10',
    'currency-dollar' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1',
    'chart-bar' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'
];

$colorClass = $colorClasses[$color] ?? $colorClasses['blue'];
$iconPath = $iconPaths[$icon] ?? $iconPaths['chart-bar'];
@endphp

<div class="bg-white rounded-lg shadow card-shadow p-6 hover-lift">
    <div class="flex items-center justify-between">
        <div class="flex-1">
            <p class="text-sm font-medium text-gray-600 mb-1">{{ $title }}</p>
            <div class="flex items-baseline space-x-2">
                <p class="text-2xl font-bold text-gray-900">{{ $value }}</p>
                
                @if($change !== null)
                    <span class="inline-flex items-center text-sm {{ $change >= 0 ? 'text-green-600' : 'text-red-600' }}">
                        @if($change >= 0)
                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 14l9-9 9 9M1 21l9-9 9 9"/>
                            </svg>
                        @else
                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 10l-9 9-9-9M23 3l-9 9-9-9"/>
                            </svg>
                        @endif
                        {{ abs($change) }}%
                    </span>
                @endif
            </div>
        </div>
        
        <div class="w-12 h-12 {{ $colorClass }} rounded-lg flex items-center justify-center">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $iconPath }}"/>
            </svg>
        </div>
    </div>
</div>