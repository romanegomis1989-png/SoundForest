<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            
            'name' => $this->name,
            'prenom' => $this->prenom,
            'pseudo' => $this->pseudo,
            'email' => $this->email,
            'date_creation' => $this->created_at,
            'date_mise_a_jour' => $this->updated_at,
        ];
    }
}
