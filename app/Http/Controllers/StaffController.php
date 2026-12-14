<?php

namespace App\Http\Controllers;

use App\Services\GeneralsService;
use Illuminate\Http\JsonResponse;

class StaffController extends Controller
{
    public function __construct(private GeneralsService $staff)
    {
    }

    public function show(string $lang): JsonResponse
    {
        $locale = $this->staff->resolveLocale($lang);

        return response()->json([
            'locale' => $locale,
            'container' => $this->staff->get($locale, "staff"),
        ]);
    }
}