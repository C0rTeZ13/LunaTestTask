<?php

namespace App\Http\Resources;

use App\Http\Support\Resources\BaseJsonResource;
use App\Models\Building;

/** @mixin Building */
class BuildingResource extends BaseJsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'address' => $this->address,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,

            'organization' => OrganizationResource::make($this->whenLoaded('organization')),
        ];
    }
}
