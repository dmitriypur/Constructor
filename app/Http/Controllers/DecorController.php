<?php

namespace App\Http\Controllers;

use App\Models\Decor;
use Illuminate\Http\Request;

class DecorController extends Controller
{
    public function index()
    {
        $decors = Decor::visible()->select('id', 'title', 'decor_category_id', 'sides_id', 'price', 'photo', 'img')->orderBy('id')->get();

        foreach ($decors as $item){
            if($item->sides_id == 1){
                $item->side = 'outer';
                $item->type = 'out-decor';
            }elseif ($item->sides_id == 2){
                $item->side = 'inner';
                $item->type = 'in-decor';
            }
        }

        return response()->json($decors);
    }
}
