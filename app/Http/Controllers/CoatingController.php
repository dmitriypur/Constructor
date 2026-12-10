<?php

namespace App\Http\Controllers;

use App\Models\Coating;
use Illuminate\Http\Request;
use App\Http\Resources\CoatingApiResource;

class CoatingController extends Controller
{
    public function index()
    {
        $coating = Coating::select('id', 'title', 'desc', 'sides_id', 'type_id', 'price', 'old_price', 'img')->get();
        return CoatingApiResource::collection($coating);
    }

    public function getCoating(){
        $coating = Coating::query()->with([
            'colorCat' => fn ($categories) => $categories->withVisibleColors(),
            'decorCat',
        ])->select('id', 'title', 'desc', 'sides_id', 'type_id', 'price', 'old_price', 'img', 'visible')->get();
        return CoatingApiResource::collection($coating);
    }
}
