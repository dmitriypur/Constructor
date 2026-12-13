<?php

namespace App\Http\Controllers;

use App\Models\Threshold;
use Illuminate\Http\Request;

class ThresholdController extends Controller
{
    public function index()
    {
        $threshold = Threshold::visible()->select('id', 'title', 'desc', 'type_id', 'price', 'photo', 'img')->orderBy('id')->get();
        foreach ($threshold as $item){
            $item->name = 'threshold';
        }
        return response()->json($threshold);
    }
}
