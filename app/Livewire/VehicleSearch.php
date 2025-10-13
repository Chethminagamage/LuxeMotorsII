<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\MongoDB\Product as MongoProduct;
use Illuminate\Support\Collection;

class VehicleSearch extends Component
{
    public $query = '';
    public $searchResults = [];
    public $showResults = false;
    public $selectedResult = -1;

    public function updatedQuery()
    {
        if (strlen($this->query) >= 2) {
            $this->searchVehicles();
            $this->showResults = true;
            $this->selectedResult = -1;
        } else {
            $this->searchResults = [];
            $this->showResults = false;
        }
    }

    public function searchVehicles()
    {
        $query = trim($this->query);
        
        if (empty($query)) {
            $this->searchResults = [];
            return;
        }

        // Search MongoDB products for brand, model matches
        $results = MongoProduct::where(function($q) use ($query) {
                $q->where('brand', 'like', "%{$query}%")
                  ->orWhere('model', 'like', "%{$query}%")
                  ->orWhere('description', 'like', "%{$query}%");
            })
            ->limit(8)
            ->get()
            ->map(function($product) {
                return [
                    'id' => (string) $product->_id, // Convert ObjectId to string
                    'brand' => $product->brand ?? '',
                    'model' => $product->model ?? '',
                    'year' => $product->year ?? '',
                    'price' => $product->price ?? 0,
                    'main_image' => $product->main_image ?? null,
                    'display_name' => ($product->year ?? '') . ' ' . ($product->brand ?? '') . ' ' . ($product->model ?? ''),
                    'formatted_price' => '$' . number_format($product->price ?? 0)
                ];
            })
            ->toArray();

        $this->searchResults = $results;
    }

    public function selectResult($index)
    {
        if (isset($this->searchResults[$index])) {
            $result = $this->searchResults[$index];
            $this->query = $result['display_name'];
            $this->hideResults();
            
            // Dispatch event to redirect to vehicle details page
            $this->dispatch('vehicle-selected', $result);
        }
    }

    public function hideResults()
    {
        $this->showResults = false;
        $this->selectedResult = -1;
    }

    public function clearSearch()
    {
        $this->query = '';
        $this->searchResults = [];
        $this->showResults = false;
        $this->selectedResult = -1;
    }

    public function handleKeydown($key)
    {
        if (!$this->showResults || empty($this->searchResults)) {
            return;
        }

        switch ($key) {
            case 'ArrowDown':
                $this->selectedResult = min($this->selectedResult + 1, count($this->searchResults) - 1);
                break;
            case 'ArrowUp':
                $this->selectedResult = max($this->selectedResult - 1, -1);
                break;
            case 'Enter':
                if ($this->selectedResult >= 0) {
                    $this->selectResult($this->selectedResult);
                } else {
                    $this->performSearch();
                }
                break;
            case 'Escape':
                $this->hideResults();
                break;
        }
    }

    public function performSearch()
    {
        if (!empty($this->query)) {
            // Dispatch event to redirect to search results page
            $this->dispatch('perform-search', $this->query);
            $this->hideResults();
        }
    }

    public function render()
    {
        return view('livewire.vehicle-search');
    }
}