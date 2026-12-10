<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ColorApiResource extends JsonResource
{
    public function toArray($request)
    {
        [$side, $type] = match ((int) $this->sides_id) {
            1 => ['outer', 'out-color'],
            2 => ['inner', 'in-color'],
            default => [null, null],
        };

        return [
            'id' => $this->id,
            'title' => $this->title,
            'sides_id' => $this->sides_id,
            'side' => $side,
            'type' => $type,
            'color_category_id' => $this->color_category_id,
            'price' => $this->price,
            'photo' => $this->photo,
            'img' => $this->img,
        ];
    }
} 