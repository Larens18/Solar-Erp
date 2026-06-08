<?php

namespace App\Http\Controllers\Retail;

use App\Http\Controllers\Controller;
use App\Services\FormDataSourceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FormDataSourceController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:Tab-Retail&Commercial');
    }

    /**
     * GET /retail/form-data-sources/{source}
     *
     * Query:
     *   - q   (string, optional): search term — returns matching options
     *   - ids (csv, optional):    fetch specific records by id (for pre-fill)
     */
    public function options(string $source, Request $request, FormDataSourceService $svc): JsonResponse
    {
        if (!$svc->exists($source)) {
            return response()->json(['ok' => false, 'message' => 'Unknown data source.'], 404);
        }

        if ($request->filled('ids')) {
            $ids = collect(explode(',', $request->query('ids')))
                ->map(fn ($x) => (int) trim($x))
                ->filter()
                ->values()
                ->all();
            return response()->json([
                'ok'   => true,
                'data' => $svc->resolve($source, $ids)->values(),
            ]);
        }

        return response()->json([
            'ok'   => true,
            'data' => $svc->search($source, $request->query('q'))->values(),
        ]);
    }
}
