<?php

namespace App\Http\Controllers;

use App\Services\GeneralsService;
use Illuminate\Http\JsonResponse;

class ResponsiveController extends Controller
{
    public function __construct(private GeneralsService $responsive)
    {
    }

    public function show(string $lang): JsonResponse
    {
        $locale = $this->responsive->resolveLocale($lang);

        return response()->json([
            'locale' => $locale,
            'container' => $this->responsive->get($locale, "responsive"),
        ]);
    }
}