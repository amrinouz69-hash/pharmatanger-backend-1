<?php

namespace App\Http\Controllers;

use App\Models\Pharmacy;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PharmacyController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Pharmacy::query()->where('city', 'Tanger');

        if ($request->filled('type'))   $query->where('guard_type', $request->type);
        if ($request->boolean('open'))  $query->openNow();
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn($q) => $q->where('name', 'like', "%$s%")
                                      ->orWhere('address', 'like', "%$s%"));
        }

        return response()->json(
            $query->orderByRaw("CASE guard_type WHEN '24h' THEN 1 WHEN 'nuit' THEN 2 ELSE 3 END")->get()
        );
    }

    public function garde(): JsonResponse
    {
        return response()->json(
            Pharmacy::garde()
                ->where('city', 'Tanger')
                ->orderByRaw("CASE guard_type WHEN '24h' THEN 1 WHEN 'nuit' THEN 2 END")
                ->get()
        );
    }

    public function show(Pharmacy $pharmacy): JsonResponse
    {
        return response()->json($pharmacy);
    }

    public function stats(): JsonResponse
    {
        $all  = Pharmacy::where('city', 'Tanger')->get();
        return response()->json([
            'total'      => $all->count(),
            'open_now'   => $all->filter(fn($p) => $p->is_open)->count(),
            'garde_24h'  => $all->where('guard_type', '24h')->count(),
            'garde_nuit' => $all->where('guard_type', 'nuit')->count(),
            'updated_at' => now()->toISOString(),
        ]);
    }
}
