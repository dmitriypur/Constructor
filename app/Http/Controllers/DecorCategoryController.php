<?php

namespace App\Http\Controllers;

use App\Models\DecorCategory;
use Illuminate\Http\Request;

class DecorCategoryController extends Controller
{
    public function index()
    {
        $cat = DecorCategory::select('id', 'name', 'sides_id', 'coating_id', 'type_id')->orderBy('id')->get();
        foreach ($cat as $item){
            if($item->sides_id == 1){
                $item->side = 'outer';
            }elseif ($item->sides_id == 2){
                $item->side = 'inner';
            }
        }
        return response()->json($cat);
    }
}
