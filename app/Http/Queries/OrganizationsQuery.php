<?php

namespace App\Http\Queries;

use App\Models\Activity;
use App\Models\Organization;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\AllowedInclude;
use Spatie\QueryBuilder\QueryBuilder;

class OrganizationsQuery extends QueryBuilder
{
    public function __construct()
    {
        parent::__construct(Organization::query());

        $this->allowedIncludes([
            AllowedInclude::relationship('building'),
            AllowedInclude::relationship('phones'),
            AllowedInclude::relationship('activities'),
        ]);

        $this->allowedSorts([
            'id',
            'name',
            'created_at',
            'updated_at',
        ]);

        $this->defaultSort('id');

        $this->allowedFilters([
            AllowedFilter::exact('id'),
            AllowedFilter::partial('name'),

            AllowedFilter::callback('building_id', function ($query, $value) {
                $query->whereHas('building', function ($q) use ($value) {
                    $q->where('id', $value);
                });
            }),

            AllowedFilter::callback('activity_id', function ($query, $value) {
                $activity = Activity::with('children.children.children')->find($value);
                if (!$activity) {
                    return;
                }

                $ids = collect([$activity->id])
                    ->merge($activity->children->pluck('id'))
                    ->merge($activity->children->flatMap->children->pluck('id'))
                    ->merge($activity->children->flatMap->children->flatMap->children->pluck('id'))
                    ->toArray();

                $query->whereHas('activities', function ($q) use ($ids) {
                    $q->whereIn('activities.id', $ids);
                });
            }),
        ]);
    }
}