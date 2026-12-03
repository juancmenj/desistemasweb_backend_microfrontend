<?php

namespace App\Http\Controllers;

use App\Services\GeneralsService;
use Illuminate\Http\JsonResponse;

class ContactoController extends Controller
{
    public function __construct(private GeneralsService $contact)
    {
    }

    public function show(string $lang): JsonResponse
    {
        $locale = $this->contact->resolveLocale($lang);

        return response()->json([
            'locale' => $locale,
            'container' => $this->contact->get($locale, "contact"),
        ]);
    }
}