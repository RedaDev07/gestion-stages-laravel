<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
use App\Models\Stage;
class DemandeStageFactory extends Factory
{
    public function definition()
    {
        return [
               'lettre_de_motivation' => $this->faker->paragraphs(3, true),
            'CV' => 'cvs/' . $this->faker->uuid . '.pdf',
            'statut' => $this->faker->randomElement(['en attente', 'acceptée']),
            'date_soumission' => now(),
            'la_duree' => $this->faker->numberBetween(1, 6),
            'email' => $this->faker->unique()->safeEmail(),
            'telephone' => $this->faker->phoneNumber(), 
            'domaine' => $this->faker->word(),
            'first_name' => $this->faker->firstName(),
            'last_name' => $this->faker->lastName(),
            'city' => $this->faker->city(),
            'message' => $this->faker->optional()->paragraph(),

            'user_id' => User::factory(),   // Assure-toi que la factory User existe
            'stage_id' => Stage::factory(), // Assure-toi que la factory Stage existe
                 'service_id' => null, // Toujours null comme demandé
        ];
    }
}