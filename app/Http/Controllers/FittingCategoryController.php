<?php

namespace App\Http\Controllers;

use App\Models\FittingCategory;
use Illuminate\Http\Request;

class FittingCategoryController extends Controller
{
    public function index()
    {
        $fitting_cats = FittingCategory::select('id', 'name')->orderBy('id')->get();
        return response()->json($fitting_cats);
    }
}
