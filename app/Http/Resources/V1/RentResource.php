<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RentResource extends JsonResource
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
            'stadiumId' => $this->stadium_id,
            'clientUserId' => $this->client_user_id,
            'managerUserId' => $this->manager_user_id,
            'createdAt' => $this->created_at,
            'updatedAt' => $this->updated_at,
            'stadium' => new StadiumResource($this->whenLoaded('stadium')),
            'client' => new UserResource($this->whenLoaded('client')),
            'manager' => new UserResource($this->whenLoaded('manager')),
        ];
    }
}
