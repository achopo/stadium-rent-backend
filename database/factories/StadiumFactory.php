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
     * Moroccan cities with approximate coordinates (ASCII names for database compatibility)
     */
    protected array $moroccanLocations = [
        'Casablanca' => ['lat' => 33.5731, 'lng' => -7.5898],
        'Rabat' => ['lat' => 34.0209, 'lng' => -6.8416],
        'Marrakech' => ['lat' => 31.6295, 'lng' => -7.9811],
        'Fes' => ['lat' => 34.0181, 'lng' => -5.0078],
        'Tanger' => ['lat' => 35.7595, 'lng' => -5.8340],
        'Agadir' => ['lat' => 30.4278, 'lng' => -9.5981],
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
            fake()->randomElement($this->stadiumSuffixes) . ' ' . $city;

        return [
            'owner_user_id' => Owner::factory(),
            'name' => $stadiumName,
            'matricule' => fake()->optional(0.7)->regexify('[A-Z]{2}-[0-9]{4}-' . substr($city, 0, 3)),
            'number_players' => fake()->randomElement([5, 6, 7, 8, 10, 11]),
            'price_per_hour' => fake()->randomElement([15000, 20000, 25000, 30000, 35000, 40000, 50000]), // 150-500 MAD
            'images' => [
                'https://placehold.co/800x600/228B22/white?text=Stadium+1',
                'https://placehold.co/800x600/228B22/white?text=Stadium+2',
                'https://placehold.co/800x600/228B22/white?text=Stadium+3',
            ],
            'latitude' => $location['lat'] + $latOffset,
            'longitude' => $location['lng'] + $lngOffset,
            'surface_type' => fake()->randomElement(['grass', 'ground']),
            'working_schedule' => [
                'lundi' => ['ouverture' => '08:00', 'fermeture' => '23:00'],
                'mardi' => ['ouverture' => '08:00', 'fermeture' => '23:00'],
                'mercredi' => ['ouverture' => '08:00', 'fermeture' => '23:00'],
                'jeudi' => ['ouverture' => '08:00', 'fermeture' => '23:00'],
                'vendredi' => ['ouverture' => '14:00', 'fermeture' => '23:00'], // Prayer time consideration
                'samedi' => ['ouverture' => '08:00', 'fermeture' => '00:00'],
                'dimanche' => ['ouverture' => '08:00', 'fermeture' => '23:00'],
            ],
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
}
