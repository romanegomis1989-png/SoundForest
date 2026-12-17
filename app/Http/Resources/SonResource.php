<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SonResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            
            'nom' => $this->nom,
            'description' => $this->description,
            'url' => 'http://localhost:8000/storage/Sons/' . $this->url,
            'format' => $this->format,
            'duree' => $this->duree,
            'popularite' => $this->popularite,
            'style_id' => $this->style_id,
            'ambiance_id' => $this->ambiance_id,
            'user_id' => $this->user_id,
            'date_creation' => $this->created_at,
            'date_mise_a_jour' => $this->updated_at,
        ];
    }
}
