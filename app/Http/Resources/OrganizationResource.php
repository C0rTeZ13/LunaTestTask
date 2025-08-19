<?php

namespace App\Http\Resources;

use App\Http\Support\Resources\BaseJsonResource;
use App\Models\Organization;

/** @mixin Organization */
class OrganizationResource extends BaseJsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,

            'building' => BuildingResource::make($this->whenLoaded('building')),
            'phones' => PhoneResource::collection($this->whenLoaded('phones')),
            'activities' => ActivityResource::collection($this->whenLoaded('activities')),
        ];
    }
}
