<?php

namespace Database\Factories;

use App\Models\Activity;
use App\Models\Organization;
use Ensi\LaravelTestFactories\BaseModelFactory;

class ActivityFactory extends BaseModelFactory
{
    protected $model = Activity::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'parent_id' => null,
        ];
    }

    public function withOrganizations(int $count = 1): self
    {
        return $this->afterCreating(function (Activity $activity) use ($count) {
            $activity->organizations()->attach(
                Organization::factory()->count($count)->create()->pluck('id')
            );
        });
    }
}