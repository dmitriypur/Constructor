<?php

namespace App\Http\Controllers;

use App\Actions\ConstructorQuote;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ConstructorQuoteController extends Controller
{
    public function __invoke(Request $request, ConstructorQuote $quote): JsonResponse
    {
        $selection = $request->validate([
            'type_id' => 'required|integer|min:1',
            'out_coating_id' => 'required|integer|min:1',
            'in_coating_id' => 'required|integer|min:1',
            'out_color_id' => 'nullable|integer|min:1',
            'in_color_id' => 'nullable|integer|min:1',
            'out_decor_id' => 'nullable|integer|min:1',
            'in_decor_id' => 'nullable|integer|min:1',
            'threshold_id' => 'nullable|integer|min:1',
            'lock_count' => 'required|integer|in:1,2',
            'closed_id' => 'nullable|integer|min:1',
            'doorknob_id' => 'nullable|integer|min:1',
            'decor_options' => 'sometimes|array',
            'decor_options.*' => 'required|array:id,index',
            'decor_options.*.id' => 'required|integer|min:1',
            'decor_options.*.index' => 'required|integer|min:0',
            'fitting_options' => 'sometimes|array',
            'fitting_options.*' => 'required|array:id,index,value',
            'fitting_options.*.id' => 'required|integer|min:1',
            'fitting_options.*.index' => 'required|integer|min:0',
            'fitting_options.*.value' => 'sometimes|required|string|max:255',
        ]);

        return response()->json(['data' => $quote->confirm($selection)]);
    }
}
