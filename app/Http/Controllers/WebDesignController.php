<?php

namespace App\Http\Controllers;

use App\Services\GeneralsService;
use Illuminate\Http\JsonResponse;

class WebDesignController extends Controller
{
    public function __construct(private GeneralsService $webDesign)
    {
    }

    public function show(string $lang): JsonResponse
    {
        $locale = $this->webDesign->resolveLocale($lang);

        return response()->json([
            'locale' => $locale,
            'container' => $this->webDesign->get($locale, "webDesign"),
        ]);
    }
}