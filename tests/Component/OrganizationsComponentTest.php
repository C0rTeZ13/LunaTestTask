<?php

use App\Models\User;
use App\Models\Organization;
use App\Models\Building;
use App\Models\Phone;
use App\Models\Activity;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\ComponentTestCase;

uses(ComponentTestCase::class, RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->headers = [
        'X-API-Token' => $this->user->api_token,
        'Accept' => 'application/json',
    ];
});

test('POST /organizations:search without token returns 401', function () {
    $this->postJson('/api/organizations:search')->assertStatus(401);
});

test('POST /organizations:in-region without token returns 401', function () {
    $this->postJson('/api/organizations:in-region')->assertStatus(401);
});

test('GET /organizations/{id} without token returns 401', function () {
    $this->getJson('/api/organizations/1')->assertStatus(401);
});

test('POST /organizations:search 200 returns paginated organizations', function () {
    Organization::factory()->count(3)->create();

    $this->postJson('/api/organizations:search', [], $this->headers)
        ->assertStatus(200)
        ->assertJsonStructure([
            'data' => [
                ['id', 'name'],
            ],
            'meta',
        ]);
});

test('POST /organizations:search partial_name works', function () {
    $org = Organization::factory()->create(['name' => 'SuperOrg']);
    Organization::factory()->create(['name' => 'OtherOrg']);

    $this->postJson('/api/organizations:search', ['filter' => ['name' => 'super']], $this->headers)
        ->assertStatus(200)
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.id', $org->id);
});

test('GET /organizations/{id} returns organization with building, phones and activities', function () {
    $org = Organization::factory()->create();
    $building = Building::factory()->create(['organization_id' => $org->id]);
    $phone = Phone::factory()->create(['organization_id' => $org->id]);
    $activity = Activity::factory()->create();
    $org->activities()->attach($activity->id);

    $this->getJson("/api/organizations/{$org->id}", $this->headers)
        ->assertStatus(200)
        ->assertJsonStructure([
            'data' => [
                'id',
                'name',
                'building',
                'phones',
                'activities',
            ],
        ])
        ->assertJsonPath('data.building.id', $building->id)
        ->assertJsonPath('data.phones.0.id', $phone->id)
        ->assertJsonPath('data.activities.0.id', $activity->id);
});

test('POST /organizations:search returns organizations by activity and children', function () {
    $parent = Activity::factory()->create();
    $child = Activity::factory()->create(['parent_id' => $parent->id]);
    $childForChild = Activity::factory()->create(['parent_id' => $child->id]);
    $org = Organization::factory()->create();
    $org->activities()->attach($childForChild->id);

    $this->postJson("/api/organizations:search", ['filter' => ['activity_id' => $parent->id]], $this->headers)
        ->assertStatus(200)
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.id', $org->id);
});
