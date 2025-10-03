@extends('layouts.customer')

@push('head')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @livewireStyles
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800;900&display=swap');
        
        * {
            font-family: 'Montserrat', sans-serif;
        }
        
        .breadcrumb-bar {
            background: #f8f9fa;
            border-bottom: 1px solid #e9ecef;
        }
    </style>
@endpush

@section('content')
    <div class="min-h-screen bg-gray-50">
        {{-- Breadcrumb --}}
        <div class="breadcrumb-bar py-4">
            <div class="container mx-auto px-6">
                <nav class="flex items-center space-x-2 text-sm text-gray-600">
                    <a href="{{ route('home') }}" class="hover:text-gray-900 transition-colors">Home</a>
                    <span>/</span>
                    <span class="text-gray-900 font-medium">Cart</span>
                </nav>
            </div>
        </div>

        {{-- Page Header --}}
        <div class="bg-white border-b border-gray-200">
            <div class="container mx-auto px-6 py-12">
                <div class="text-center">
                    <h1 class="text-4xl font-bold text-gray-900 mb-4">Shopping Cart</h1>
                    <p class="text-xl text-gray-600">Review your luxury vehicle selections</p>
                </div>
            </div>
        </div>

        {{-- Cart Content --}}
        <div class="container mx-auto px-6 py-12">
            <livewire:cart.cart-manager />
        </div>
    </div>
@endsection

@push('scripts')
    @livewireScripts
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
@endpush