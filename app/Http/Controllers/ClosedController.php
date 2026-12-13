<?php

namespace App\Http\Controllers;

use App\Models\Closed;
use Illuminate\Http\Request;
use function Psy\debug;

class ClosedController extends Controller
{
    public function index()
    {
//        $closeds = Closed::select('id', 'title', 'description', 'myoptions', 'name', 'type_id', 'fitting_categories_id', 'price', 'out_photo', 'in_photo', 'img')->with(['option'])->get();
        $closeds = Closed::visible()->select('id', 'title', 'description', 'options', 'name', 'type_id', 'fitting_categories_id', 'price', 'out_photo', 'in_photo', 'img', 'electro', 'two_closed')->orderBy('id')->get();
        foreach ($closeds as $closed){
            if($closed['out_photo'] && $closed['in_photo']){
                $closed['photo'] = [$closed['out_photo'], $closed['in_photo']];
            }else{
                $closed['photo'] = $closed['out_photo'];
            }

            unset($closed['out_photo']);
            unset($closed['in_photo']);
        }
        return response()->json($closeds);
    }
}
