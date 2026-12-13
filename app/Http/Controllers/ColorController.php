<?php

namespace App\Http\Controllers;

use App\Models\Color;
use Illuminate\Http\Request;
use App\Http\Resources\ColorApiResource;

class ColorController extends Controller
{
    public function index()
    {
        $colors = Color::visible()->select('id', 'title', 'sides_id', 'color_category_id', 'price', 'photo', 'img')->orderBy('id')->get();
        return ColorApiResource::collection($colors);
    }
}
