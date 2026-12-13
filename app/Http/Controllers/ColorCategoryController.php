<?php

namespace App\Http\Controllers;

use App\Models\ColorCategory;
use Illuminate\Http\Request;

class ColorCategoryController extends Controller
{
    public function index()
    {
        $cat = ColorCategory::withVisibleColors()->select('id', 'name', 'sides_id', 'coating_id')->orderBy('id')->get();
        foreach ($cat as $item){
            if($item->sides_id == 1){
                $item->side = 'outer';
            }elseif ($item->sides_id == 2){
                $item->side = 'inner';
            }

            $item->name = trim(preg_replace('~\(.*?\)~', '', $item->name));
        }
        return response()->json($cat);
    }
}
