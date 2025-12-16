<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Moroccan first names
     */
    protected array $moroccanFirstNames = [
        'Mohammed',
        'Ahmed',
        'Youssef',
        'Omar',
        'Hassan',
        'Khalid',
        'Rachid',
        'Hamid',
        'Mustapha',
        'Samir',
        'Karim',
        'Nabil',
        'Mehdi',
        'Amine',
        'Adil',
        'Mounir',
        'Abdelkader',
        'Driss',
        'Jamal',
        'Reda',
        'Fatima',
        'Khadija',
        'Aicha',
        'Meryem',
        'Zineb',
        'Salma',
        'Hajar',
        'Imane',
        'Sara',
        'Nadia',
        'Samira',
        'Latifa',
        'Houda',
        'Amina',
        'Layla',
        'Nawal',
        'Soukaina',
        'Ghita',
        'Hanane',
        'Ilham',
    ];

    /**
     * Moroccan last names
     */
    protected array $moroccanLastNames = [
        'Alami',
        'Benani',
        'Chraibi',
        'Daoudi',
        'El Fassi',
        'Filali',
        'Guessous',
        'Hajji',
        'Idrissi',
        'Jebli',
        'Kettani',
        'Lahlou',
        'Mansouri',
        'Naciri',
        'Ouazzani',
        'Qadiri',
        'Raissouni',
        'Sefrioui',
        'Tazi',
        'Zniber',
        'Benjelloun',
        'Belhaj',
        'Chakir',
        'Essaadi',
        'Fikri',
        'Ghazali',
        'Hammouchi',
        'Jaidi',
        'Kabbaj',
        'Lamrani',
        'Mekouar',
        'Nouri',
        'Ouazzani',
        'Rahmouni',
        'Sabri',
        'Tahiri',
        'Wahbi',
        'Zaki',
        'Amrani',
        'Berrada',
    ];

    /**
     * Moroccan cities
     */
    protected array $moroccanCities = [
        'Casablanca',
        'Rabat',
        'Marrakech',
        'Fès',
        'Tanger',
        'Agadir',
        'Meknès',
        'Oujda',
        'Kenitra',
        'Tétouan',
        'Salé',
        'Nador',
        'Mohammedia',
        'El Jadida',
        'Béni Mellal',
        'Khémisset',
        'Taza',
        'Settat',
        'Berrechid',
        'Khouribga',
    ];

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->randomElement($this->moroccanFirstNames),
            'last_name' => fake()->randomElement($this->moroccanLastNames),
            'cin' => $this->generateMoroccanCIN(),
            'phone_number' => $this->generateMoroccanPhone(),
            'status' => fake()->randomElement(['pending', 'verified', 'blocked']),
            'cin_image' => 'https://placehold.co/640x480/png?text=CIN+' . fake()->randomNumber(4),
            'selfie_image' => 'https://placehold.co/640x480/png?text=Selfie+' . fake()->randomNumber(4),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Generate Moroccan CIN format (1-2 letters + 6 digits)
     */
    protected function generateMoroccanCIN(): string
    {
        $letters = ['A', 'B', 'BE', 'BH', 'BJ', 'BK', 'CD', 'D', 'E', 'EE', 'F', 'G', 'H', 'I', 'J', 'JA', 'JB', 'JE', 'JH', 'JK', 'K', 'L', 'M', 'N', 'P', 'PA', 'PB', 'Q', 'R', 'S', 'T', 'U', 'V', 'W', 'WA', 'WB', 'X', 'Z', 'ZT'];
        return fake()->randomElement($letters) . fake()->unique()->numerify('######');
    }

    /**
     * Generate Moroccan phone number (+212 format)
     */
    protected function generateMoroccanPhone(): string
    {
        $prefixes = ['6', '7']; // Mobile prefixes
        $prefix = fake()->randomElement($prefixes);
        return '+212' . $prefix . fake()->numerify('########');
    }

    /**
     * Indicate that the user is verified.
     */
    public function verified(): static
    {
        return $this->state(fn(array $attributes) => [
            'status' => 'verified',
        ]);
    }

    /**
     * Indicate that the user is pending.
     */
    public function pending(): static
    {
        return $this->state(fn(array $attributes) => [
            'status' => 'pending',
        ]);
    }

    /**
     * Indicate that the user is blocked.
     */
    public function blocked(): static
    {
        return $this->state(fn(array $attributes) => [
            'status' => 'blocked',
        ]);
    }
}
