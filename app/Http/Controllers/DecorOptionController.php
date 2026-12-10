<?php

namespace App\Http\Controllers;

use App\Models\DecorOption;
use Illuminate\Http\Request;

class DecorOptionController extends Controller
{
    public function index()
    {
        $options = DecorOption::visible()->select('id', 'title', 'type', 'desc', 'img', 'options')->get();

        return response()->json($options);
    }
}
