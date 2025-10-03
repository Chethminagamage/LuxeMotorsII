<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\Admin;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        $luxuryBrands = [
            'Ferrari', 'Lamborghini', 'Porsche', 'Mercedes-Benz', 'BMW', 'Audi',
            'Bentley', 'Rolls-Royce', 'Aston Martin', 'McLaren', 'Bugatti', 'Koenigsegg'
        ];

        $models = [
            'Ferrari' => ['488 GTB', 'F8 Tributo', 'SF90 Stradale', 'Roma', 'Portofino'],
            'Lamborghini' => ['Huracán', 'Aventador', 'Urus', 'Gallardo', 'Countach'],
            'Porsche' => ['911 Carrera', '718 Cayman', 'Panamera', 'Cayenne', 'Macan'],
            'Mercedes-Benz' => ['S-Class', 'E-Class', 'AMG GT', 'G-Class', 'SLS AMG'],
            'BMW' => ['M3', 'M5', 'i8', 'X5 M', '7 Series'],
            'Audi' => ['R8', 'RS6', 'A8', 'Q7', 'TT RS']
        ];

        $brand = $this->faker->randomElement($luxuryBrands);
        $availableModels = $models[$brand] ?? ['Luxury Model'];

        return [
            'admin_id' => null, // Don't reference specific admin IDs in tests
            'brand' => $brand,
            'model' => $this->faker->randomElement($availableModels),
            'year' => $this->faker->numberBetween(2018, 2024),
            'price' => $this->faker->numberBetween(50000, 3000000), // $50k to $3M
            'mileage' => $this->faker->numberBetween(0, 50000),
            'status' => $this->faker->randomElement(['available', 'sold', 'reserved', 'maintenance']),
            'name' => 'BMW X5', // Default name for tests
            'stock_quantity' => 10, // Default stock for tests
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }

    public function available(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'available',
        ]);
    }

    public function expensive(): static
    {
        return $this->state(fn (array $attributes) => [
            'price' => $this->faker->numberBetween(500000, 3000000),
            'brand' => $this->faker->randomElement(['Ferrari', 'Lamborghini', 'Bugatti', 'Koenigsegg']),
        ]);
    }
}