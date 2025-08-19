<?php

namespace Database\Factories;

use App\Models\Organization;
use Ensi\LaravelTestFactories\BaseModelFactory;

class OrganizationFactory extends BaseModelFactory
{
    protected $model = Organization::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->company,
            'created_at' => $this->faker->dateTime(),
            'updated_at' => $this->faker->dateTime(),
        ];
    }
}
