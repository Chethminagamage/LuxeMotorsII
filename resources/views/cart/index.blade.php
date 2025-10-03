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
        
        .elegant-card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            transition: all 0.3s ease;
        }
        
        .elegant-card:hover {
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            border-color: #D4AF37;
        }
        
        .cart-item {
            transition: all 0.3s ease;
            border-bottom: 1px solid #f3f4f6;
        }
        
        .cart-item:hover {
            background-color: #fafafa;
        }
        
        .cart-item:last-child {
            border-bottom: none;
        }
        
        .btn-primary {
            background: #1a1a1a;
            color: white;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            background: #2a2a2a;
            transform: translateY(-1px);
        }
        
        .btn-secondary {
            background: white;
            color: #1a1a1a;
            border: 2px solid #D4AF37;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-secondary:hover {
            background: #D4AF37;
            color: #1a1a1a;
            transform: translateY(-1px);
        }
        
        .quantity-btn {
            width: 32px;
            height: 32px;
            border: 1px solid #d1d5db;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
            background: white;
        }
        
        .quantity-btn:hover {
            border-color: #D4AF37;
            background-color: #D4AF37;
            color: white;
        }
        
        .quantity-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
        
        .quantity-btn:disabled:hover {
            border-color: #d1d5db;
            background-color: white;
            color: inherit;
        }
        
        .remove-btn {
            color: #ef4444;
            padding: 8px;
            border-radius: 8px;
            transition: all 0.2s ease;
        }
        
        .remove-btn:hover {
            background-color: #fef2f2;
            color: #dc2626;
        }
        
        .price-highlight {
            color: #dc2626;
            font-weight: 800;
        }
        
        .total-highlight {
            color: #D4AF37;
            font-weight: 800;
        }
        
        .empty-cart {
            text-align: center;
            padding: 4rem 2rem;
            color: #6b7280;
        }
        
        .empty-cart-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 1.5rem;
            color: #d1d5db;
        }
        
        .fade-in {
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.5s ease, transform 0.5s ease;
        }
        
        .fade-in.visible {
            opacity: 1;
            transform: translateY(0);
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