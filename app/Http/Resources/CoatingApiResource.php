<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CoatingApiResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'desc' => $this->desc,
            'sides_id' => $this->sides_id,
            'side' => $this->side,
            'name' => $this->side_name,
            'type_id' => $this->type_id,
            'price' => $this->price,
            'old_price' => $this->old_price,
            'img' => $this->img,
            'visible' => $this->visible ?? null,
            'colorCat' => $this->whenLoaded('colorCat'),
            'decorCat' => $this->whenLoaded('decorCat'),
        ];
    }
} 