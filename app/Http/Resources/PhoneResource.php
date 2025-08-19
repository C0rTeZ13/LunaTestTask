<?php

namespace App\Http\Resources;

use App\Http\Support\Resources\BaseJsonResource;
use App\Models\Phone;

/** @mixin Phone */
class PhoneResource extends BaseJsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'number' => $this->number,

            'organization' => OrganizationResource::make($this->whenLoaded('organization')),
        ];
    }
}
