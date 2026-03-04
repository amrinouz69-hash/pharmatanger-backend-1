<?php

namespace App\Http\Controllers;

use App\Models\Garde;
use App\Models\Pharmacy;
use Illuminate\Http\JsonResponse;
use Carbon\Carbon;

class GardeController extends Controller
{
    public function today(): JsonResponse
    {
        $today  = Carbon::today()->toDateString();
        $gardes = Garde::where('date', $today)->get();
        $pharmacies = $this->matchPharmacies($gardes->pluck('pharmacy_name')->toArray());

        return response()->json([
            'date'       => $today,
            'type'       => $gardes->first()?->type ?? 'aucun',
            'count'      => $pharmacies->count(),
            'gardes'     => $gardes->pluck('pharmacy_name'),
            'pharmacies' => $pharmacies,
        ]);
    }

    public function byDate(string $date): JsonResponse
    {
        $parsed = Carbon::createFromFormat('Y-m-d', $date)->toDateString();
        $gardes = Garde::where('date', $parsed)->get();
        $pharmacies = $this->matchPharmacies($gardes->pluck('pharmacy_name')->toArray());

        return response()->json([
            'date'       => $parsed,
            'type'       => $gardes->first()?->type ?? 'aucun',
            'count'      => $pharmacies->count(),
            'gardes'     => $gardes->pluck('pharmacy_name'),
            'pharmacies' => $pharmacies,
        ]);
    }

    private function matchPharmacies(array $names)
    {
        $matched = collect();

        foreach ($names as $name) {
            // Cherche d'abord par planning_name exact
            $found = Pharmacy::where('planning_name', $name)->first();

            if ($found) {
                $matched->push($found);
            }
        }

        return $matched->unique('id')->values();
    }
}
