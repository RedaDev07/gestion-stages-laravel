<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ServiceFactory extends Factory
{
    public function definition()
    {
        $services = [
            [
                'nom_service' => 'Développement Informatique',
                'responsable' => 'Mohamed El Amrani'
            ],
            [
                'nom_service' => 'Ressources Humaines',
                'responsable' => 'Sophie Martin'
            ],
            [
                'nom_service' => 'Marketing Digital',
                'responsable' => 'Alexandre Dubois'
            ],
            [
                'nom_service' => 'Comptabilité et Finance',
                'responsable' => 'Fatima Zahra Benali'
            ],
            [
                'nom_service' => 'Support Technique',
                'responsable' => 'Karim Chafi'
            ]
        ];

        return $this->faker->randomElement($services);
    }
}