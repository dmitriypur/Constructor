<?php

namespace App\Http\Controllers;

use App\Models\Type;
use Illuminate\Http\Request;

class TypeController extends Controller
{
    public function index()
    {
        $types = Type::select('id', 'title', 'price', 'old_price', 'code')->get();
        foreach ($types as $type){
            $type->type = 'assignment';
        }
        return response()->json($types);
    }
}
