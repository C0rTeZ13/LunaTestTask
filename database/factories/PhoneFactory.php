<?php

namespace Database\Factories;

use App\Models\Organization;
use Ensi\LaravelTestFactories\BaseModelFactory;

class PhoneFactory extends BaseModelFactory
{
    public function definition(): array
    {
        return [
            'organization_id' => Organization::factory(),
            'number' => $this->faker->phoneNumber(),
        ];
    }
}
