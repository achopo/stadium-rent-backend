<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OwnerResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'userId' => $this->user_id,
            'numberStadiums' => $this->number_stadiums,
            'subscriptionEnd' => $this->subscription_end,
            'addedBySuperAdmin' => $this->added_by_super_admin,
            'createdAt' => $this->created_at,
            'updatedAt' => $this->updated_at,
            'user' => new UserResource($this->whenLoaded('user')),
            'stadiums' => StadiumResource::collection($this->whenLoaded('stadiums')),
        ];
    }
}
