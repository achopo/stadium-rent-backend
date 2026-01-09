<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OwnerStadiumResource extends JsonResource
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
            'name' => $this->name,
            'matricule' => $this->matricule,
            'numberPlayers' => $this->number_players,
            'pricePerHour' => $this->price_per_hour,
            'images' => $this->images,
            'status' => $this->isOpen() ? 'open' : 'closed',
            'city' => $this->city,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'surfaceType' => $this->surface_type,
            'workingSchedule' => $this->working_schedule,
            'managers' => $this->managers->map(function ($manager) {
                return [
                    'id' => $manager->user->id,
                    'name' => $manager->user->name,
                    'lastName' => $manager->user->last_name,
                ];
            }),
            'createdAt' => $this->created_at,
            'updatedAt' => $this->updated_at,
        ];
    }
}