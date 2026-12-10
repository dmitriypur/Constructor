<?php

namespace App\Http\Controllers;

use App\Actions\ConstructorQuote;
use App\Actions\RenderConstructorImages;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use RuntimeException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ConstructorImageController extends Controller
{
    public function store(Request $request, ConstructorQuote $quotes, RenderConstructorImages $images): JsonResponse
    {
        $data = $request->validate(['confirmation_id' => 'required|uuid']);
        $confirmed = $quotes->confirmed($data['confirmation_id']);

        try {
            $id = $images->render($confirmed);
        } catch (RuntimeException $exception) {
            report($exception);

            return response()->json(['message' => 'Не удалось подготовить изображения двери.'], 500);
        }

        $pair = [];
        foreach (['out', 'in'] as $side) {
            $parameters = ['pair' => $id, 'side' => $side];
            $pair[$side] = [
                'url' => route('constructor.image', $parameters),
                'download_url' => route('constructor.image', $parameters + ['download' => 1]),
            ];
        }

        return response()->json(['data' => $pair], 201);
    }

    public function show(Request $request, string $pair, string $side, RenderConstructorImages $images): BinaryFileResponse
    {
        $path = $images->path($pair, $side);
        abort_unless(is_file($path), 404);

        $headers = ['Content-Type' => 'image/png'];
        if ($request->boolean('download')) {
            return response()->download($path, "door-{$side}.png", $headers);
        }

        return response()->file($path, $headers);
    }
}
