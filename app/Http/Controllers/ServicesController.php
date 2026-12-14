<?php

namespace App\Http\Controllers;

use App\Services\GeneralsService;
use Illuminate\Http\JsonResponse;

class ServicesController extends Controller
{
    public function __construct(private GeneralsService $services)
    {
    }

    public function show(string $lang): JsonResponse
    {
        $locale = $this->services->resolveLocale($lang);

        return response()->json([
            'locale' => $locale,
            'container' => $this->services->get($locale, "services"),
        ]);
    }
}