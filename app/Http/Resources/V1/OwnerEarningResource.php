<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OwnerEarningResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'ownerUserId' => $this->owner_user_id,
            'stadiumId' => $this->stadium_id,
            'createdAt' => $this->created_at,
            'updatedAt' => $this->updated_at,
            'owner' => new OwnerResource($this->whenLoaded('owner')),
            'stadium' => new StadiumResource($this->whenLoaded('stadium')),
        ];
    }
}
