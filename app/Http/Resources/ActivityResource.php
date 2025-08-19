<?php

namespace App\Http\Resources;

use App\Http\Support\Resources\BaseJsonResource;
use App\Models\Activity;

/** @mixin Activity */
class ActivityResource extends BaseJsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,

            'children' => ActivityResource::collection($this->whenLoaded('children')),
            'organizations' => OrganizationResource::collection($this->whenLoaded('organizations')),
        ];
    }
}
