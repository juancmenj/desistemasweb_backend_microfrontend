<?php

namespace App\Http\Controllers;

use App\Services\GeneralsService;
use Illuminate\Http\JsonResponse;

class PortfolioController extends Controller
{
    public function __construct(private GeneralsService $portfolio)
    {
    }

    public function show(string $lang): JsonResponse
    {
        $locale = $this->portfolio->resolveLocale($lang);

        return response()->json([
            'locale' => $locale,
            'container' => $this->portfolio->get($locale, "portfolio"),
        ]);
    }
}