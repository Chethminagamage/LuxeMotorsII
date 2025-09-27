<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProductManagement extends Component
{
    use WithPagination, WithFileUploads;

    // Form properties (aligned with database schema)
    public $brand = '';
    public $model = '';
    public $year = '';
    public $price = '';
    public $status = 'available';
    
    // New vehicle specifications
    public $mileage = '';
    public $engine = '';
    public $fuel_type = '';
    public $gearbox = '';
    public $drive = '';
    
    // Images
    public $main_image;
    public $gallery_images = [];
    
    // Vehicle details
    public $description = '';
    public $location = 'Colombo, Sri Lanka';
    public $publish_on_site = true;
    public $feature_vehicle = false;
    public $color = '';
    public $doors = '';
    public $seats = '';
    public $body_type = '';
    
    // Component state
    public $editing = false;
    public $editingProductId = null;
    public $showForm = false;
    public $showView = false;
    public $viewingProduct = null;
    public $search = '';
    public $sortField = 'brand';
    public $sortDirection = 'asc';

    protected $rules = [
        // Basic vehicle info
        'brand' => 'required|min:2|max:100',
        'model' => 'required|min:2|max:100',
        'year' => 'required|integer|min:1900',
        'price' => 'required|numeric|min:0',
        'status' => 'required|in:available,sold,reserved',
        
        // Vehicle specifications
        'mileage' => 'nullable|integer|min:0',
        'engine' => 'nullable|string|max:100',
        'fuel_type' => 'nullable|in:Petrol,Diesel,Electric,Hybrid,Plug-in Hybrid',
        'gearbox' => 'nullable|in:Manual,Automatic,CVT,Semi-Automatic',
        'drive' => 'nullable|in:FWD,RWD,AWD,4WD',
        
        // Images
        'main_image' => 'nullable|image|max:2048', // 2MB max
        'gallery_images.*' => 'nullable|image|max:2048',
        
        // Vehicle details
        'description' => 'nullable|string',
        'location' => 'nullable|string|max:255',
        'publish_on_site' => 'boolean',
        'feature_vehicle' => 'boolean',
        'color' => 'nullable|string|max:50',
        'doors' => 'nullable|integer|min:2|max:6',
        'seats' => 'nullable|integer|min:2|max:9',
        'body_type' => 'nullable|string|max:50',
    ];

    protected function getYearRule()
    {
        return 'required|integer|min:1900|max:' . (date('Y') + 1);
    }

    public function mount()
    {
        // Ensure only admin users can access this component
        if (!Auth::check() || Auth::user()->user_type !== 'admin') {
            abort(403, 'Unauthorized');
        }
    }

    public function render()
    {
        $products = Product::query()
            ->when($this->search, function ($query) {
                $query->where('brand', 'like', '%' . $this->search . '%')
                      ->orWhere('model', 'like', '%' . $this->search . '%')
                      ->orWhere('year', 'like', '%' . $this->search . '%');
            })
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate(10);

        return view('livewire.product-management', compact('products'))
            ->layout('components.admin.layout');
    }

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortDirection = 'asc';
        }
        $this->sortField = $field;
    }

    public function showCreateForm()
    {
        $this->resetForm();
        $this->showForm = true;
        $this->editing = false;
    }

    public function edit($productId)
    {
        $product = Product::findOrFail($productId);
        $this->editingProductId = $productId;
        
        // Basic info
        $this->brand = $product->brand;
        $this->model = $product->model;
        $this->year = $product->year;
        $this->price = $product->price;
        $this->status = $product->status;
        
        // Vehicle specifications
        $this->mileage = $product->mileage;
        $this->engine = $product->engine;
        $this->fuel_type = $product->fuel_type;
        $this->gearbox = $product->gearbox;
        $this->drive = $product->drive;
        
        // Vehicle details
        $this->description = $product->description;
        $this->location = $product->location ?? 'Colombo, Sri Lanka';
        $this->publish_on_site = $product->publish_on_site ?? true;
        $this->feature_vehicle = $product->feature_vehicle ?? false;
        $this->color = $product->color;
        $this->doors = $product->doors;
        $this->seats = $product->seats;
        $this->body_type = $product->body_type;
        
        $this->editing = true;
        $this->showForm = true;
    }

    public function save()
    {
        // Sanitize integer fields - convert empty strings to null
        $this->mileage = $this->mileage === '' ? null : $this->mileage;
        $this->doors = $this->doors === '' ? null : $this->doors;
        $this->seats = $this->seats === '' ? null : $this->seats;
        
        $rules = $this->rules;
        $rules['year'] = $this->getYearRule();
        $this->validate($rules);

        // Handle image uploads
        $mainImagePath = null;
        $galleryImagePaths = [];
        
        if ($this->main_image) {
            $mainImagePath = $this->main_image->store('vehicles/main', 'public');
        }
        
        if ($this->gallery_images) {
            foreach ($this->gallery_images as $image) {
                if ($image) {
                    $galleryImagePaths[] = $image->store('vehicles/gallery', 'public');
                }
            }
        }
        
        $vehicleData = [
            // Basic info
            'brand' => $this->brand,
            'model' => $this->model,
            'year' => $this->year,
            'price' => $this->price,
            'status' => $this->status,
            'admin_id' => Auth::id(),
            
            // Vehicle specifications  
            'mileage' => $this->mileage ?: null,
            'engine' => $this->engine ?: null,
            'fuel_type' => $this->fuel_type ?: null,
            'gearbox' => $this->gearbox ?: null,
            'drive' => $this->drive ?: null,
            
            // Vehicle details
            'description' => $this->description ?: null,
            'location' => $this->location ?: 'Colombo, Sri Lanka',
            'publish_on_site' => $this->publish_on_site,
            'feature_vehicle' => $this->feature_vehicle,
            'color' => $this->color ?: null,
            'doors' => $this->doors ?: null,
            'seats' => $this->seats ?: null,
            'body_type' => $this->body_type ?: null,
        ];
        
        // Add images to data if uploaded
        if ($mainImagePath) {
            $vehicleData['main_image'] = $mainImagePath;
        }
        if (!empty($galleryImagePaths)) {
            $vehicleData['gallery_images'] = $galleryImagePaths;
        }

        if ($this->editing) {
            $product = Product::findOrFail($this->editingProductId);
            
            // Only update image fields if new images were uploaded
            if (!$mainImagePath) {
                unset($vehicleData['main_image']);
            }
            if (empty($galleryImagePaths)) {
                unset($vehicleData['gallery_images']);
            }
            
            $product->update($vehicleData);
            session()->flash('message', 'Vehicle updated successfully!');
        } else {
            Product::create($vehicleData);
            session()->flash('message', 'Vehicle added successfully!');
        }

        $this->resetForm();
        $this->showForm = false;
    }

    public function view($productId)
    {
        $this->viewingProduct = Product::findOrFail($productId);
        $this->showView = true;
    }

    public function closeView()
    {
        $this->showView = false;
        $this->viewingProduct = null;
    }

    public function delete($productId)
    {
        $product = Product::findOrFail($productId);
        
        // Delete associated images if they exist
        if ($product->main_image) {
            Storage::disk('public')->delete($product->main_image);
        }
        if ($product->gallery_images) {
            foreach ($product->gallery_images as $imagePath) {
                Storage::disk('public')->delete($imagePath);
            }
        }
        
        $product->delete();
        session()->flash('message', 'Vehicle deleted successfully!');
    }

    public function cancel()
    {
        $this->resetForm();
        $this->showForm = false;
    }

    private function resetForm()
    {
        // Basic info
        $this->brand = '';
        $this->model = '';
        $this->year = '';
        $this->price = '';
        $this->status = 'available';
        
        // Vehicle specifications
        $this->mileage = '';
        $this->engine = '';
        $this->fuel_type = '';
        $this->gearbox = '';
        $this->drive = '';
        
        // Images
        $this->main_image = null;
        $this->gallery_images = [];
        
        // Vehicle details
        $this->description = '';
        $this->location = 'Colombo, Sri Lanka';
        $this->publish_on_site = true;
        $this->feature_vehicle = false;
        $this->color = '';
        $this->doors = '';
        $this->seats = '';
        $this->body_type = '';
        
        $this->editing = false;
        $this->editingProductId = null;
        $this->resetValidation();
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }
}
