<?php

namespace App\Http\Controllers;

use App\Services\GeneralsService;
use Illuminate\Http\JsonResponse;

class FooterController extends Controller
{
    public function __construct(private GeneralsService $footer) {}

    public function show(string $lang): JsonResponse
    {
        $locale = $this->footer->resolveLocale($lang);

        return response()->json([
            'locale' => $locale,
            'container'   => $this->footer->get($locale, "footer"),
        ]);
    }
}