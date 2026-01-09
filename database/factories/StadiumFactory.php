<?php

namespace Database\Factories;

use App\Models\Owner;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Stadium>
 */
class StadiumFactory extends Factory
{
    /**
     * Available stadium images
     */
    protected array $availableImages = [
        'stadiums/a7f3d9e2b1c4f6a8d9e1b2c3f4a5d6e7b8c9d0e1.jpg',
        'stadiums/b9d2e4f6a8c1d3e5f7a9b1c3d5e7f9a1b3c5d7e9.jpg',
        'stadiums/c3f5a7b9d1e3f5a7b9d1e3f5a7b9d1e3f5a7b9d1.jpg',
        'stadiums/d8e1f3a5b7c9d1e3f5a7b9c1d3e5f7a9b1c3d5e7.jpg',
        'stadiums/e2f4a6b8c0d2e4f6a8b0c2d4e6f8a0b2c4d6e8f0.jpg',
    ];

    /**
     * Moroccan cities with approximate coordinates (ASCII names for database compatibility)
     */
    protected array $moroccanLocations = [
        'Tangier' => ['lat' => 35.7595, 'lng' => -5.8340],
        'Casablanca' => ['lat' => 33.5731, 'lng' => -7.5898],
        'Rabat' => ['lat' => 34.0209, 'lng' => -6.8416],
        'Marrakech' => ['lat' => 31.6295, 'lng' => -7.9811],
        'Agadir' => ['lat' => 30.4278, 'lng' => -9.5981],
        'Fes' => ['lat' => 34.0181, 'lng' => -5.0078],
        'Meknes' => ['lat' => 33.8730, 'lng' => -5.5407],
        'Oujda' => ['lat' => 34.6867, 'lng' => -1.9114],
        'Kenitra' => ['lat' => 34.2610, 'lng' => -6.5802],
        'Tetouan' => ['lat' => 35.5889, 'lng' => -5.3626],
        'Sale' => ['lat' => 34.0531, 'lng' => -6.7985],
        'Mohammedia' => ['lat' => 33.6861, 'lng' => -7.3829],
        'El Jadida' => ['lat' => 33.2316, 'lng' => -8.5007],
        'Beni Mellal' => ['lat' => 32.3373, 'lng' => -6.3498],
        'Khemisset' => ['lat' => 33.8242, 'lng' => -6.0662],
        'Settat' => ['lat' => 33.0016, 'lng' => -7.6166],
    ];

    /**
     * Moroccan stadium name prefixes
     */
    protected array $stadiumPrefixes = [
        'Complexe Sportif',
        'Stade',
        'Terrain',
        'Centre Sportif',
        'Espace Football',
        'Arena',
        'Mini Stade',
        'Foot5',
        'Urban Foot',
        'City Foot',
    ];

    /**
     * Moroccan stadium name suffixes
     */
    protected array $stadiumSuffixes = [
        'Al Wahda',
        'Al Nasr',
        'Al Fath',
        'Al Amal',
        'Al Majd',
        'Olympic',
        'Royal',
        'Les Verts',
        'Les Champions',
        'El Massira',
        'Mohammed V',
        'Hassan II',
    ];

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $city = fake()->randomElement(array_keys($this->moroccanLocations));
        $location = $this->moroccanLocations[$city];

        // Add small random offset to location (within ~2km)
        $latOffset = fake()->randomFloat(4, -0.02, 0.02);
        $lngOffset = fake()->randomFloat(4, -0.02, 0.02);

        $stadiumName = fake()->randomElement($this->stadiumPrefixes) . ' ' .
            fake()->randomElement($this->stadiumSuffixes);

        // Select 2-4 random images from available images
        $numberOfImages = fake()->numberBetween(2, 4);
        $selectedImages = fake()->randomElements($this->availableImages, $numberOfImages);

        return [
            'owner_user_id' => Owner::factory(),
            'name' => $stadiumName,
            'matricule' => fake()->optional(0.7)->regexify('[A-Z]{2}-[0-9]{4}-' . substr($city, 0, 3)),
            'number_players' => fake()->randomElement([5, 6, 7, 8, 10, 11]),
            'price_per_hour' => fake()->randomElement([100, 150, 200, 250, 300, 350, 400, 450, 500, 600, 700, 800, 900, 1000]), // 100-1000 DH
            'images' => $selectedImages,
            'city' => $city,
            'latitude' => $location['lat'] + $latOffset,
            'longitude' => $location['lng'] + $lngOffset,
            'surface_type' => fake()->randomElement(['grass', 'ground']),
            'working_schedule' => [
                'monday'    => ['from' => '08:00', 'to' => '23:00'],
                'tuesday'   => ['from' => '08:00', 'to' => '23:00'],
                'wednesday' => ['from' => '08:00', 'to' => '23:00'],
                'thursday'  => ['from' => '08:00', 'to' => '23:00'],
                'friday'    => ['from' => '07:00', 'to' => '23:00'],
                'saturday'  => ['from' => '08:00', 'to' => '23:00'],
                'sunday'    => ['from' => '08:00', 'to' => '23:00'],
            ]
        ];
    }

    /**
     * Stadium with grass surface (gazon).
     */
    public function grass(): static
    {
        return $this->state(fn(array $attributes) => [
            'surface_type' => 'grass',
        ]);
    }

    /**
     * Stadium with ground surface (terre battue).
     */
    public function ground(): static
    {
        return $this->state(fn(array $attributes) => [
            'surface_type' => 'ground',
        ]);
    }

    /**
     * Stadium in a specific city.
     */
    public function inCity(string $city): static
    {
        return $this->state(function (array $attributes) use ($city) {
            $location = $this->moroccanLocations[$city] ?? $this->moroccanLocations['Casablanca'];
            $latOffset = fake()->randomFloat(4, -0.02, 0.02);
            $lngOffset = fake()->randomFloat(4, -0.02, 0.02);

            return [
                'city' => $city,
                'latitude' => $location['lat'] + $latOffset,
                'longitude' => $location['lng'] + $lngOffset,
            ];
        });
    }
}
