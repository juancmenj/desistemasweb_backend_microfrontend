<?php

namespace App\Http\Controllers;

use App\Services\GeneralsService;
use App\Services\WebPacksContentService;
use Illuminate\Http\JsonResponse;

class WebPacksController extends Controller
{
    public function __construct(
        private GeneralsService $webPaks,
        private WebPacksContentService $content,
    ) {
    }

    public function show(string $lang): JsonResponse
    {
        $locale = $this->webPaks->resolveLocale($lang);

        $json = $this->webPaks->get($locale, "webPaks");

        // Respuesta construida por partes
        $jsonData = [
            'webpacksContent' => $json['webpacksContent'] ?? null,
            'beneficios' => $json['beneficios'] ?? [],
            'paquetes' => $this->content->buildPaquetes($json['paquetes'] ?? [], $locale),
        ];

        return response()->json([
            'locale' => $locale,
            'container' => $jsonData,
        ]);
    }
}