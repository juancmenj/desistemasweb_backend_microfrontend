<?php

namespace App\Http\Controllers;

use App\Services\GeneralsService;
use Illuminate\Http\JsonResponse;

class AboutUsController extends Controller
{
    public function __construct(private GeneralsService $aboutUs)
    {
    }

    public function show(string $lang): JsonResponse
    {
        $locale = $this->aboutUs->resolveLocale($lang);

        return response()->json([
            'locale' => $locale,
            'container' => $this->aboutUs->get($locale, "aboutUs"),
        ]);
    }
}