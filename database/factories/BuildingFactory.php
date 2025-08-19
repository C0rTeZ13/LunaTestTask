<?php

namespace Database\Factories;

use App\Common\Data\AddressData;
use App\Models\Building;
use Ensi\LaravelTestFactories\BaseModelFactory;

class BuildingFactory extends BaseModelFactory
{
    protected $model = Building::class;

    public function definition(): array
    {
        return [
            'organization_id' => OrganizationFactory::new(),
            'address' => $this->faker->exactly(AddressData::factory()->make()),
            'latitude' => $this->faker->latitude,
            'longitude' => $this->faker->longitude,

            'created_at' => $this->faker->dateTime(),
            'updated_at' => $this->faker->dateTime(),
        ];
    }
}
