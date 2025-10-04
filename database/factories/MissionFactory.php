<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class MissionFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'complaint_number' => 'CMP-' . $this->faker->unique()->numberBetween(1000, 9999),
            'customer_name'    => $this->faker->name(),
            'customer_phone'   => $this->faker->phoneNumber(),
            'title'            => $this->faker->sentence(3),
            'description'      => $this->faker->optional()->paragraph(),
            'address'          => $this->faker->optional()->address(),
            'street'           => $this->faker->streetName(),
            'plot_number'      => $this->faker->bothify('##??'),
            'warning_icon'     => $this->faker->optional()->randomElement(['water-leak', 'light-off', 'electric', 'road-block']),
            'qrcode'           => 'QR' . $this->faker->unique()->numberBetween(1000, 9999),
            'is_completed'     => $this->faker->boolean(),
            'completed_at'     => $this->faker->optional()->dateTimeThisYear(),
            'location_lat'     => $this->faker->latitude(),
            'location_long'    => $this->faker->longitude(),

            // خلي IDs دي قيم موجودة فعلاً عندك
            'license_type_id'  => 1,
            'municipality_id'  => 1,
            'priority_id'      => 3,
            'neighborhood_id'  => 1,
            'category_id'      => 1,
            'statue_id' => 5,
        ];
    }
}
