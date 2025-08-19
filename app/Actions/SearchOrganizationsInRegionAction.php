<?php

namespace App\Actions;

use App\Models\Organization;
use Illuminate\Database\Eloquent\Collection;

class SearchOrganizationsInRegionAction
{
    public function execute(array $fields): Collection
    {
        $minLat = $fields['min_lat'];
        $maxLat = $fields['max_lat'];
        $minLng = $fields['min_lng'];
        $maxLng = $fields['max_lng'];

        return Organization::query()->whereHas('building', function ($query) use ($minLat, $maxLat, $minLng, $maxLng) {
            $query->whereBetween('latitude', [$minLat, $maxLat])
                ->whereBetween('longitude', [$minLng, $maxLng]);
        })->with("building")->get();
    }
}
