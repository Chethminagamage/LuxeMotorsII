@extends('layouts.customer')

@section('title', 'Search Results - LuxeMotors')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="container mx-auto px-6">
        <!-- Search Header -->
        <div class="mb-8">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
                <div class="mb-4 md:mb-0">
                    <h1 class="text-2xl md:text-3xl font-bold text-gray-900 mb-2">
                        @if($query)
                            Search Results for "{{ $query }}"
                        @else
                            All Vehicles
                        @endif
                    </h1>
                    <p class="text-gray-600">
                        {{ $resultsCount }} {{ Str::plural('vehicle', $resultsCount) }} found
                    </p>
                </div>
            </div>
            
            <!-- New Search -->
            <div class="bg-white rounded-lg shadow-sm p-4 max-w-md">
                <label class="block text-sm font-medium text-gray-700 mb-2">Refine your search</label>
                <livewire:vehicle-search />
            </div>
        </div>

        @if($results->count() > 0)
            <!-- Results List -->
            <div class="space-y-4">
                @foreach($results as $vehicle)
                    <div class="bg-white rounded-lg shadow-md hover:shadow-lg transition-shadow duration-300 p-4 md:p-6">
                        <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                            <!-- Vehicle Info -->
                            <div class="flex-1 mb-4 md:mb-0">
                                <div class="flex flex-col md:flex-row md:items-center mb-3">
                                    <h3 class="text-lg md:text-xl font-bold text-gray-900 mb-2 md:mb-0 md:mr-3">
                                        {{ $vehicle->year }} {{ $vehicle->brand }} {{ $vehicle->model }}
                                    </h3>
                                    @if($vehicle->feature_vehicle)
                                        <span class="bg-yellow-500 text-black px-2 py-1 rounded-full text-xs font-bold w-fit">
                                            FEATURED
                                        </span>
                                    @endif
                                </div>
                                
                                <!-- Vehicle Specifications -->
                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 text-sm text-gray-600 mb-3">
                                    @if($vehicle->engine)
                                        <div class="flex items-center">
                                            <svg class="w-4 h-4 mr-2 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                            </svg>
                                            <span class="font-medium truncate">{{ $vehicle->engine }}</span>
                                        </div>
                                    @endif
                                    @if($vehicle->mileage)
                                        <div class="flex items-center">
                                            <svg class="w-4 h-4 mr-2 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2z"/>
                                            </svg>
                                            <span>{{ number_format($vehicle->mileage) }} km</span>
                                        </div>
                                    @endif
                                    @if($vehicle->fuel_type)
                                        <div class="flex items-center">
                                            <svg class="w-4 h-4 mr-2 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                            </svg>
                                            <span>{{ ucfirst($vehicle->fuel_type) }}</span>
                                        </div>
                                    @endif
                                    @if($vehicle->gearbox)
                                        <div class="flex items-center">
                                            <svg class="w-4 h-4 mr-2 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                            </svg>
                                            <span>{{ ucfirst($vehicle->gearbox) }}</span>
                                        </div>
                                    @endif
                                </div>
                                
                                <!-- Additional Info -->
                                @if($vehicle->color || $vehicle->doors)
                                    <div class="flex flex-wrap gap-4 text-sm text-gray-500">
                                        @if($vehicle->color)
                                            <span class="flex items-center">
                                                <span class="w-3 h-3 rounded-full bg-gray-400 mr-1"></span>
                                                {{ $vehicle->color }}
                                            </span>
                                        @endif
                                        @if($vehicle->doors)
                                            <span>{{ $vehicle->doors }} doors</span>
                                        @endif
                                    </div>
                                @endif
                            </div>
                            
                            <!-- Price and Action -->
                            <div class="flex flex-row md:flex-col items-center md:items-end justify-between md:justify-center md:ml-6">
                                <div class="text-2xl md:text-3xl font-bold text-yellow-600 md:mb-3">
                                    ${{ number_format($vehicle->price) }}
                                </div>
                                <a href="{{ route('product.show', $vehicle->_id) }}" 
                                   class="bg-gray-900 text-white px-4 md:px-6 py-2 md:py-3 rounded-lg hover:bg-yellow-600 transition duration-300 font-medium text-sm md:text-base">
                                    View Details
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <!-- No Results -->
            <div class="text-center py-16">
                <svg class="mx-auto h-24 w-24 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 12h6m-6-4h6m2 5.291A7.962 7.962 0 0112 15c-2.34 0-4.513-.751-6.281-2.028.031-.137.061-.277.092-.418A8.002 8.002 0 0112 3a8.002 8.002 0 016.281 8.582c-.031.137-.061.277-.092.418A7.962 7.962 0 0115 13.291V16.5a2.25 2.25 0 01-2.25 2.25h-5.5A2.25 2.25 0 015 16.5v-3.209z"/>
                </svg>
                <h3 class="mt-4 text-2xl font-medium text-gray-900">No vehicles found</h3>
                <p class="mt-2 text-gray-500 max-w-md mx-auto">
                    @if($query)
                        We couldn't find any vehicles matching "{{ $query }}". Try searching with different keywords or browse our brands.
                    @else
                        There are no vehicles available at the moment.
                    @endif
                </p>
                <div class="mt-6 space-x-4">
                    <a href="{{ route('home') }}" class="bg-yellow-500 text-black px-6 py-3 rounded-lg font-medium hover:bg-yellow-400 transition duration-300">
                        Back to Home
                    </a>
                    <a href="{{ route('brands.index') }}" class="bg-gray-900 text-white px-6 py-3 rounded-lg font-medium hover:bg-gray-800 transition duration-300">
                        Browse Brands
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection