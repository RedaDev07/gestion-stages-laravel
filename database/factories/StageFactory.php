<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class StageFactory extends Factory
{
    public function definition()
    {
        return [
            'Poste' => $this->faker->jobTitle(),
            'Localisation' => $this->faker->city(),
            'Date_Annonce' => $this->faker->date(),
            'Compétences_Techniques' => implode(', ', $this->faker->words(5)),
            'Compétences_Comportementales' => implode(', ', $this->faker->words(3)),
            'Conditions' => $this->faker->sentence(),
            'Date_Début' => $this->faker->dateTimeBetween('now', '+1 month'),
            'Date_Fin' => $this->faker->dateTimeBetween('+2 months', '+4 months'),
        ];
    }
}