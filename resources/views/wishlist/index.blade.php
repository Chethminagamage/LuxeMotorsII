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
        
        .wishlist-item {
            transition: all 0.3s ease;
            border-bottom: 1px solid #f3f4f6;
        }
        
        .wishlist-item:hover {
            background-color: #fafafa;
        }
        
        .wishlist-item:last-child {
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
        
        .btn-danger {
            background: white;
            color: #dc2626;
            border: 2px solid #dc2626;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-danger:hover {
            background: #dc2626;
            color: white;
            transform: translateY(-1px);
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
        
        .move-to-cart-btn {
            color: #D4AF37;
            padding: 8px;
            border-radius: 8px;
            transition: all 0.2s ease;
        }
        
        .move-to-cart-btn:hover {
            background-color: #fef3cd;
            color: #B8941F;
        }
        
        .price-highlight {
            color: #dc2626;
            font-weight: 800;
        }
        
        .empty-wishlist {
            text-align: center;
            padding: 4rem 2rem;
            color: #6b7280;
        }
        
        .empty-wishlist-icon {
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
        
        .wishlist-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 2rem;
        }
        
        @media (max-width: 768px) {
            .wishlist-grid {
                grid-template-columns: 1fr;
            }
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
                    <span class="text-gray-900 font-medium">Wishlist</span>
                </nav>
            </div>
        </div>

        {{-- Page Header --}}
        <div class="bg-white border-b border-gray-200">
            <div class="container mx-auto px-6 py-12">
                <div class="text-center">
                    <h1 class="text-4xl font-bold text-gray-900 mb-4">My Wishlist</h1>
                    <p class="text-xl text-gray-600">Your saved luxury vehicles</p>
                </div>
            </div>
        </div>

        {{-- Wishlist Content --}}
        <div class="container mx-auto px-6 py-12">
            <livewire:wishlist.wishlist-manager />
        </div>
    </div>
@endsection

@push('scripts')
    @livewireScripts
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
@endpush
