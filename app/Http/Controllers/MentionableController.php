<?php

namespace App\Http\Controllers;

use App\Services\MentionableService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MentionableController extends Controller
{
    public function search(Request $request, MentionableService $service): JsonResponse
    {
        $q = trim((string) $request->query('q', ''));
        $results = $service->search($q);

        return response()->json([
            'ok'   => true,
            'data' => $results->values(),
        ]);
    }
}
