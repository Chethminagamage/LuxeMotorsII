<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Vehicle Management</h1>
        <a href="{{ route('admin.dashboard') }}" class="text-admin-blue hover:underline">
            ← Back to Dashboard
        </a>
    </div>

    <!-- Flash Messages -->
    @if (session()->has('message'))
        <div class="bg-green-50 border border-green-200 rounded-lg p-4">
            <div class="text-green-800">{{ session('message') }}</div>
        </div>
    @endif

    <!-- Search and Filters -->
    <div class="bg-white rounded-lg shadow card-shadow p-6">
        <div class="flex items-center space-x-4">
            <div class="flex-1">
                <input wire:model.live="search" 
                       type="text" 
                       placeholder="Search by brand or model..." 
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-admin-blue focus:border-transparent">
            </div>
            <button wire:click="showCreateForm" 
                    class="bg-admin-blue text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                Add New Vehicle
            </button>
        </div>
    </div>

    <!-- Vehicle Form Modal -->
    @if($showForm)
        <div class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50" 
             wire:click="cancel">
            <div class="relative top-10 mx-auto p-6 border w-11/12 lg:w-3/4 xl:w-1/2 shadow-lg rounded-lg bg-white"
                 wire:click.stop>
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-xl font-semibold text-gray-900">
                        {{ $editing ? 'Edit Vehicle' : 'Add New Vehicle' }}
                    </h3>
                    <button wire:click="cancel" 
                            class="text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
                </div>

                <form wire:submit.prevent="save" class="space-y-8" enctype="multipart/form-data">
                    <!-- Image Upload Section -->
                    <div class="bg-gray-50 p-6 rounded-lg">
                        <h4 class="text-lg font-semibold text-gray-900 mb-4">Vehicle Images</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Main Image -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Main Image</label>
                                <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 text-center hover:border-admin-blue transition-colors">
                                    <input wire:model="main_image" type="file" accept="image/*" class="hidden" id="main_image">
                                    <label for="main_image" class="cursor-pointer">
                                        <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                            <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                        <p class="mt-2 text-sm text-gray-600">Click to upload main image</p>
                                        <p class="text-xs text-gray-500">PNG, JPG up to 10MB</p>
                                    </label>
                                </div>
                                @error('main_image') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                @if($main_image)
                                    <div class="mt-2">
                                        <img src="{{ $main_image->temporaryUrl() }}" alt="Preview" class="w-full h-32 object-cover rounded-lg">
                                    </div>
                                @endif
                            </div>

                            <!-- Gallery Images -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Gallery Images (Up to 4)</label>
                                <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 text-center hover:border-admin-blue transition-colors">
                                    <input wire:model="gallery_images" type="file" accept="image/*" multiple class="hidden" id="gallery_images">
                                    <label for="gallery_images" class="cursor-pointer">
                                        <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                            <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                        <p class="mt-2 text-sm text-gray-600">Click to upload gallery images</p>
                                        <p class="text-xs text-gray-500">PNG, JPG up to 10MB each</p>
                                    </label>
                                </div>
                                @error('gallery_images.*') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                @if($gallery_images)
                                    <div class="mt-2 grid grid-cols-2 gap-2">
                                        @foreach($gallery_images as $index => $image)
                                            @if($index < 4)
                                                <img src="{{ $image->temporaryUrl() }}" alt="Gallery {{ $index + 1 }}" class="w-full h-20 object-cover rounded">
                                            @endif
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Basic Information -->
                    <div>
                        <h4 class="text-lg font-semibold text-gray-900 mb-4">Basic Information</h4>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <!-- Brand -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Brand <span class="text-red-500">*</span></label>
                                <input wire:model="brand" 
                                       type="text" 
                                       placeholder="e.g., BMW, Mercedes-Benz, Audi"
                                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-admin-blue focus:border-transparent">
                                @error('brand') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <!-- Model -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Model <span class="text-red-500">*</span></label>
                                <input wire:model="model" 
                                       type="text" 
                                       placeholder="e.g., X5, E-Class, A4"
                                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-admin-blue focus:border-transparent">
                                @error('model') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <!-- Year -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Year <span class="text-red-500">*</span></label>
                                <input wire:model="year" 
                                       type="number" 
                                       min="1900" 
                                       max="{{ date('Y') + 1 }}"
                                       placeholder="{{ date('Y') }}"
                                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-admin-blue focus:border-transparent">
                                @error('year') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <!-- Price -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Price ($) <span class="text-red-500">*</span></label>
                                <input wire:model="price" 
                                       type="number" 
                                       step="1000" 
                                       min="0"
                                       placeholder="75000"
                                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-admin-blue focus:border-transparent">
                                @error('price') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <!-- Mileage -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Mileage (km)</label>
                                <input wire:model="mileage" 
                                       type="number" 
                                       min="0"
                                       placeholder="15000"
                                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-admin-blue focus:border-transparent">
                                @error('mileage') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <!-- Color -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Color</label>
                                <input wire:model="color" 
                                       type="text" 
                                       placeholder="e.g., Black, White, Silver"
                                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-admin-blue focus:border-transparent">
                                @error('color') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Engine & Performance -->
                    <div>
                        <h4 class="text-lg font-semibold text-gray-900 mb-4">Engine & Performance</h4>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <!-- Engine -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Engine</label>
                                <input wire:model="engine" 
                                       type="text" 
                                       placeholder="e.g., 3.0L V6 Turbo"
                                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-admin-blue focus:border-transparent">
                                @error('engine') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <!-- Fuel Type -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Fuel Type</label>
                                <select wire:model="fuel_type" 
                                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-admin-blue focus:border-transparent">
                                    <option value="">Select Fuel Type</option>
                                    <option value="Petrol">Petrol</option>
                                    <option value="Diesel">Diesel</option>
                                    <option value="Hybrid">Hybrid</option>
                                    <option value="Electric">Electric</option>
                                    <option value="Plug-in Hybrid">Plug-in Hybrid</option>
                                </select>
                                @error('fuel_type') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <!-- Gearbox -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Gearbox</label>
                                <select wire:model="gearbox" 
                                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-admin-blue focus:border-transparent">
                                    <option value="">Select Gearbox</option>
                                    <option value="Manual">Manual</option>
                                    <option value="Automatic">Automatic</option>
                                    <option value="CVT">CVT</option>
                                    <option value="Semi-Automatic">Semi-Automatic</option>
                                </select>
                                @error('gearbox') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <!-- Drive -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Drive</label>
                                <select wire:model="drive" 
                                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-admin-blue focus:border-transparent">
                                    <option value="">Select Drive</option>
                                    <option value="FWD">Front Wheel Drive (FWD)</option>
                                    <option value="RWD">Rear Wheel Drive (RWD)</option>
                                    <option value="AWD">All Wheel Drive (AWD)</option>
                                    <option value="4WD">Four Wheel Drive (4WD)</option>
                                </select>
                                @error('drive') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <!-- Body Type -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Body Type</label>
                                <select wire:model="body_type" 
                                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-admin-blue focus:border-transparent">
                                    <option value="">Select Body Type</option>
                                    <option value="Sedan">Sedan</option>
                                    <option value="SUV">SUV</option>
                                    <option value="Coupe">Coupe</option>
                                    <option value="Convertible">Convertible</option>
                                    <option value="Hatchback">Hatchback</option>
                                    <option value="Wagon">Wagon</option>
                                    <option value="Pickup">Pickup</option>
                                    <option value="Van">Van</option>
                                </select>
                                @error('body_type') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <!-- Doors -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Doors</label>
                                <select wire:model="doors" 
                                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-admin-blue focus:border-transparent">
                                    <option value="">Select Doors</option>
                                    <option value="2">2 Doors</option>
                                    <option value="3">3 Doors</option>
                                    <option value="4">4 Doors</option>
                                    <option value="5">5 Doors</option>
                                </select>
                                @error('doors') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <!-- Seats -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Seats</label>
                                <select wire:model="seats" 
                                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-admin-blue focus:border-transparent">
                                    <option value="">Select Seats</option>
                                    <option value="2">2 Seats</option>
                                    <option value="4">4 Seats</option>
                                    <option value="5">5 Seats</option>
                                    <option value="7">7 Seats</option>
                                    <option value="8">8 Seats</option>
                                </select>
                                @error('seats') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <!-- Location -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Location</label>
                                <input wire:model="location" 
                                       type="text" 
                                       placeholder="e.g., Sydney, Melbourne"
                                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-admin-blue focus:border-transparent">
                                @error('location') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <!-- Status -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Status <span class="text-red-500">*</span></label>
                                <select wire:model="status" 
                                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-admin-blue focus:border-transparent">
                                    <option value="">Select Status</option>
                                    <option value="available">Available</option>
                                    <option value="sold">Sold</option>
                                    <option value="reserved">Reserved</option>
                                </select>
                                @error('status') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Description -->
                    <div>
                        <h4 class="text-lg font-semibold text-gray-900 mb-4">Description & Settings</h4>
                        <div class="space-y-4">
                            <!-- Description -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                                <textarea wire:model="description" 
                                          rows="4"
                                          placeholder="Describe the vehicle's features, condition, and unique selling points..."
                                          class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-admin-blue focus:border-transparent"></textarea>
                                @error('description') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <!-- Settings -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Publish on Site -->
                                <div class="flex items-center">
                                    <input wire:model="publish_on_site" 
                                           type="checkbox" 
                                           id="publish_on_site"
                                           class="h-4 w-4 text-admin-blue focus:ring-admin-blue border-gray-300 rounded">
                                    <label for="publish_on_site" class="ml-2 block text-sm text-gray-900">
                                        Publish on Website
                                    </label>
                                </div>

                                <!-- Feature Vehicle -->
                                <div class="flex items-center">
                                    <input wire:model="feature_vehicle" 
                                           type="checkbox" 
                                           id="feature_vehicle"
                                           class="h-4 w-4 text-admin-blue focus:ring-admin-blue border-gray-300 rounded">
                                    <label for="feature_vehicle" class="ml-2 block text-sm text-gray-900">
                                        Feature this Vehicle
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200">
                        <button type="button" 
                                wire:click="cancel" 
                                class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                            Cancel
                        </button>
                        <button type="submit" 
                                class="px-6 py-2 bg-admin-blue text-white rounded-lg hover:bg-blue-700 transition-colors">
                            {{ $editing ? 'Update Vehicle' : 'Add Vehicle' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Vehicles Table -->
    <div class="bg-white rounded-lg shadow card-shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200" wire:key="products-table">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Image
                        </th>
                        <th wire:click="sortBy('brand')" 
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100">
                            <div class="flex items-center space-x-1">
                                <span>Vehicle</span>
                                @if($sortField === 'brand')
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                              d="{{ $sortDirection === 'asc' ? 'M5 15l7-7 7 7' : 'M19 9l-7 7-7-7' }}"/>
                                    </svg>
                                @endif
                            </div>
                        </th>
                        <th wire:click="sortBy('price')" 
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100">
                            <div class="flex items-center space-x-1">
                                <span>Price</span>
                                @if($sortField === 'price')
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                              d="{{ $sortDirection === 'asc' ? 'M5 15l7-7 7 7' : 'M19 9l-7 7-7-7' }}"/>
                                    </svg>
                                @endif
                            </div>
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Specifications
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Status
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Settings
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Actions
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($products as $product)
                        <tr class="hover:bg-gray-50" wire:key="product-{{ $product->_id ?? $product->id }}">
                            <!-- Image -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="w-16 h-16 rounded-lg overflow-hidden bg-gray-100 flex items-center justify-center">
                                    @if($product->main_image ?? false)
                                        <img src="{{ asset('storage/' . $product->main_image) }}" 
                                             alt="{{ $product->brand }} {{ $product->model }}" 
                                             class="w-full h-full object-cover">
                                    @elseif(isset($product->gallery_images) && is_array($product->gallery_images) && count($product->gallery_images) > 0)
                                        <img src="{{ asset('storage/' . $product->gallery_images[0]) }}" 
                                             alt="{{ $product->brand }} {{ $product->model }}" 
                                             class="w-full h-full object-cover">
                                    @else
                                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                    @endif
                                </div>
                            </td>

                            <!-- Vehicle -->
                            <td class="px-6 py-4">
                                <div class="text-sm font-medium text-gray-900">{{ $product->brand }} {{ $product->model }}</div>
                                <div class="text-sm text-gray-500">{{ $product->year }} • 
                                    {{ is_array($product->exterior_color ?? null) ? ($product->exterior_color['name'] ?? 'Color not specified') : ($product->color ?? 'Color not specified') }}
                                </div>
                                @php
                                    $location = is_array($product->location ?? null) ? ($product->location['address'] ?? $product->location['city'] ?? null) : ($product->location ?? null);
                                @endphp
                                @if($location)
                                    <div class="text-xs text-gray-400">📍 {{ $location }}</div>
                                @endif
                            </td>

                            <!-- Price -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                @php
                                    $price = isset($product->price) && is_numeric($product->price) ? $product->price : 0;
                                @endphp
                                <div class="text-sm font-medium text-gray-900">${{ number_format($price, 0) }}</div>
                                @if($product->mileage)
                                    <div class="text-sm text-gray-500">{{ number_format($product->mileage) }} km</div>
                                @endif
                            </td>

                            <!-- Specifications -->
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900">
                                    @php
                                        $engine = is_array($product->engine ?? null) ? ($product->engine['type'] ?? '') : ($product->engine ?? '');
                                        $transmission = $product->transmission ?? $product->gearbox ?? '';
                                    @endphp
                                    @if($engine)
                                        <div>• {{ $engine }}</div>
                                    @endif
                                    @if($product->fuel_type)
                                        <div>• {{ $product->fuel_type }}</div>
                                    @endif
                                    @if($transmission)
                                        <div>• {{ $transmission }}</div>
                                    @endif
                                    @if($product->body_type)
                                        <div class="text-xs text-gray-500">{{ $product->body_type }}
                                            @if($product->doors) • {{ $product->doors }} doors @endif
                                            @if($product->seats) • {{ $product->seats }} seats @endif
                                        </div>
                                    @endif
                                </div>
                            </td>

                            <!-- Status -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <x-admin.status-badge :status="$product->status" />
                            </td>

                            <!-- Settings -->
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <div class="flex flex-col space-y-1">
                                    @php
                                        $isPublished = $product->publish_on_site ?? ($product->status === 'available');
                                        $isFeatured = $product->feature_vehicle ?? ($product->popularity_score > 0);
                                    @endphp
                                    @if($isPublished)
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            Published
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                            Draft
                                        </span>
                                    @endif
                                    @if($isFeatured)
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                            Featured
                                        </span>
                                    @endif

                                </div>
                            </td>

                            <!-- Actions -->
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                @php
                                    $productId = $product->_id ?? $product->id;
                                @endphp
                                <div class="flex space-x-2" wire:key="actions-{{ $productId }}">
                                    <button wire:click.prevent="view('{{ $productId }}')" 
                                            wire:key="view-btn-{{ $productId }}"
                                            wire:loading.attr="disabled"
                                            wire:target="view"
                                            class="inline-flex items-center px-3 py-1 border border-gray-300 rounded-md text-xs font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                        View
                                    </button>
                                    <button wire:click.prevent="edit('{{ $productId }}')" 
                                            wire:key="edit-btn-{{ $productId }}"
                                            wire:loading.attr="disabled"
                                            wire:target="edit"
                                            class="inline-flex items-center px-3 py-1 border border-admin-blue rounded-md text-xs font-medium text-admin-blue bg-white hover:bg-blue-50 transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                        Edit
                                    </button>
                                    <button wire:click.prevent="delete('{{ $productId }}')" 
                                            wire:key="delete-btn-{{ $productId }}"
                                            wire:confirm="Are you sure you want to delete this vehicle?"
                                            wire:loading.attr="disabled"
                                            wire:target="delete"
                                            class="inline-flex items-center px-3 py-1 border border-red-300 rounded-md text-xs font-medium text-red-600 bg-white hover:bg-red-50 transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                        Delete
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center">
                                <div class="text-gray-500">
                                    <svg class="w-12 h-12 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                                    </svg>
                                    <p class="text-lg font-medium">No vehicles found</p>
                                    <p class="text-sm">Start by adding some luxury vehicles to your inventory.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="px-6 py-3 bg-gray-50 border-t border-gray-200">
            {{ $products->links() }}
        </div>
    </div>

    <!-- Vehicle View Modal -->
    @if($showView && $viewingProduct)
        <div class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50" 
             wire:click="closeView">
            <div class="relative top-10 mx-auto p-6 border w-11/12 lg:w-4/5 xl:w-3/4 shadow-lg rounded-lg bg-white"
                 wire:click.stop>
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-2xl font-bold text-gray-900">
                        {{ $viewingProduct->brand }} {{ $viewingProduct->model }} ({{ $viewingProduct->year }})
                    </h3>
                    <button wire:click="closeView" 
                            class="text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Left Column - Images -->
                    <div>
                        <div class="space-y-4">
                            <!-- Main Image -->
                            @php
                                $mainImageUrl = $viewingProduct->main_image ?? null;
                            @endphp
                            @if($mainImageUrl)
                                <div class="w-full h-80 rounded-lg overflow-hidden bg-gray-100">
                                    <img src="{{ asset('storage/' . $mainImageUrl) }}" 
                                         alt="{{ $viewingProduct->brand }} {{ $viewingProduct->model }}" 
                                         class="w-full h-full object-cover">
                                </div>
                            @endif

                            <!-- Gallery Images -->
                            @php
                                $galleryImages = [];
                                if ($viewingProduct->gallery_images && is_array($viewingProduct->gallery_images)) {
                                    $galleryImages = array_slice($viewingProduct->gallery_images, 0, 4);
                                }
                            @endphp
                            @if(count($galleryImages) > 0)
                                <div class="grid grid-cols-4 gap-2">
                                    @foreach($galleryImages as $image)
                                        @php
                                            $imageUrl = $image;
                                        @endphp
                                        @if($imageUrl)
                                            <div class="w-full h-20 rounded overflow-hidden bg-gray-100">
                                                <img src="{{ asset('storage/' . $imageUrl) }}" 
                                                     alt="Gallery image" 
                                                     class="w-full h-full object-cover">
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Right Column - Details -->
                    <div class="space-y-6">
                        <!-- Price and Status -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <div class="flex items-center justify-between">
                                <div>
                                    @php
                                        // Handle price format
                                        $displayPrice = isset($viewingProduct->price) && is_numeric($viewingProduct->price) ? $viewingProduct->price : 0;
                                    @endphp
                                    <h4 class="text-3xl font-bold text-gray-900">${{ number_format($displayPrice, 0) }}</h4>
                                    @if($viewingProduct->mileage)
                                        <p class="text-gray-600">{{ number_format($viewingProduct->mileage) }} km</p>
                                    @endif
                                </div>
                                <div class="text-right">
                                    @php
                                        $status = $viewingProduct->status ?? $viewingProduct->availability_status ?? 'available';
                                    @endphp
                                    <x-admin.status-badge :status="$status" />
                                    @if($viewingProduct->feature_vehicle)
                                        <div class="mt-2">
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                                ⭐ Featured Vehicle
                                            </span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Basic Information -->
                        <div>
                            <h5 class="text-lg font-semibold text-gray-900 mb-3">Vehicle Details</h5>
                            <div class="grid grid-cols-2 gap-4 text-sm">
                                <div>
                                    <span class="font-medium text-gray-600">Brand:</span>
                                    <span class="text-gray-900">{{ $viewingProduct->brand }}</span>
                                </div>
                                <div>
                                    <span class="font-medium text-gray-600">Model:</span>
                                    <span class="text-gray-900">{{ $viewingProduct->model }}</span>
                                </div>
                                <div>
                                    <span class="font-medium text-gray-600">Year:</span>
                                    <span class="text-gray-900">{{ $viewingProduct->year }}</span>
                                </div>
                                <div>
                                    <span class="font-medium text-gray-600">Color:</span>
                                    @php
                                        $color = 'Not specified';
                                        if (isset($viewingProduct->exterior_color)) {
                                            $color = is_array($viewingProduct->exterior_color) 
                                                ? ($viewingProduct->exterior_color['name'] ?? 'Not specified')
                                                : $viewingProduct->exterior_color;
                                        } elseif (isset($viewingProduct->color)) {
                                            $color = $viewingProduct->color;
                                        }
                                    @endphp
                                    <span class="text-gray-900">{{ $color }}</span>
                                </div>
                                @if($viewingProduct->body_type)
                                    <div>
                                        <span class="font-medium text-gray-600">Body Type:</span>
                                        <span class="text-gray-900">{{ $viewingProduct->body_type }}</span>
                                    </div>
                                @endif
                                @if($viewingProduct->doors)
                                    <div>
                                        <span class="font-medium text-gray-600">Doors:</span>
                                        <span class="text-gray-900">{{ $viewingProduct->doors }}</span>
                                    </div>
                                @endif
                                @if($viewingProduct->seats)
                                    <div>
                                        <span class="font-medium text-gray-600">Seats:</span>
                                        <span class="text-gray-900">{{ $viewingProduct->seats }}</span>
                                    </div>
                                @endif
                                @if($viewingProduct->location)
                                    <div>
                                        <span class="font-medium text-gray-600">Location:</span>
                                        @php
                                            $location = is_array($viewingProduct->location) 
                                                ? ($viewingProduct->location['address'] ?? $viewingProduct->location['city'] ?? 'Not specified')
                                                : $viewingProduct->location;
                                        @endphp
                                        <span class="text-gray-900">{{ $location }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Engine & Performance -->
                        @if($viewingProduct->engine || $viewingProduct->fuel_type || $viewingProduct->gearbox || $viewingProduct->drive)
                            <div>
                                <h5 class="text-lg font-semibold text-gray-900 mb-3">Engine & Performance</h5>
                                <div class="grid grid-cols-1 gap-2 text-sm">
                                    @if($viewingProduct->engine)
                                        <div class="flex items-center">
                                            <span class="w-6 text-center mr-2">🔧</span>
                                            <span class="font-medium text-gray-600 mr-2">Engine:</span>
                                            @php
                                                $engine = is_array($viewingProduct->engine) 
                                                    ? ($viewingProduct->engine['type'] ?? $viewingProduct->engine['description'] ?? 'Engine info available')
                                                    : $viewingProduct->engine;
                                            @endphp
                                            <span class="text-gray-900">{{ $engine }}</span>
                                        </div>
                                    @endif
                                    @if($viewingProduct->fuel_type)
                                        <div class="flex items-center">
                                            <span class="w-6 text-center mr-2">⛽</span>
                                            <span class="font-medium text-gray-600 mr-2">Fuel Type:</span>
                                            <span class="text-gray-900">{{ $viewingProduct->fuel_type }}</span>
                                        </div>
                                    @endif
                                    @if($viewingProduct->gearbox || $viewingProduct->transmission)
                                        <div class="flex items-center">
                                            <span class="w-6 text-center mr-2">⚙️</span>
                                            <span class="font-medium text-gray-600 mr-2">Transmission:</span>
                                            <span class="text-gray-900">{{ $viewingProduct->transmission ?? $viewingProduct->gearbox }}</span>
                                        </div>
                                    @endif
                                    @if($viewingProduct->drive)
                                        <div class="flex items-center">
                                            <span class="w-6 text-center mr-2">🚗</span>
                                            <span class="font-medium text-gray-600 mr-2">Drive:</span>
                                            <span class="text-gray-900">{{ $viewingProduct->drive }}</span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endif

                        <!-- Description -->
                        @if($viewingProduct->description)
                            <div>
                                <h5 class="text-lg font-semibold text-gray-900 mb-3">Description</h5>
                                <p class="text-gray-700 leading-relaxed">{{ $viewingProduct->description }}</p>
                            </div>
                        @endif

                        <!-- Publication Status -->
                        <div>
                            <h5 class="text-lg font-semibold text-gray-900 mb-3">Publication Settings</h5>
                            <div class="flex space-x-4">
                                @php
                                    $isPublished = $viewingProduct->publish_on_site ?? ($viewingProduct->availability_status === 'available');
                                @endphp
                                @if($isPublished)
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                        ✓ Published on Website
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-gray-100 text-gray-800">
                                        Draft (Not Published)
                                    </span>
                                @endif

                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex justify-end space-x-3 pt-6 mt-8 border-t border-gray-200">
                    @php
                        $productId = $viewingProduct->_id ?? $viewingProduct->id;
                    @endphp
                    <button wire:click="edit('{{ $productId }}')" 
                            class="px-6 py-2 bg-admin-blue text-white rounded-lg hover:bg-blue-700 transition-colors">
                        Edit Vehicle
                    </button>
                    <button wire:click="closeView" 
                            class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                        Close
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>