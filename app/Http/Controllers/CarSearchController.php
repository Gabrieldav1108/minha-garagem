<?php

namespace App\Http\Controllers;

use App\Services\FipeException;
use App\Services\FipeService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CarSearchController extends Controller
{
    public function __invoke(Request $request, FipeService $fipe): Response
    {
        $brand = $request->string('brand')->toString();
        $model = $brand === '' ? '' : $request->string('model')->toString();
        $year = $model === '' ? '' : $request->string('year')->toString();

        $brands = $models = $years = [];
        $vehicle = $error = null;

        try {
            $brands = $fipe->brands();
            $models = $brand === '' ? [] : $fipe->models($brand);
            $years = $model === '' ? [] : $fipe->years($brand, $model);
            $vehicle = $year === '' ? null : $fipe->vehicle($brand, $model, $year);
        } catch (FipeException $e) {
            $error = $e->getMessage();
        }

        return Inertia::render('cars/search', [
            'selection' => compact('brand', 'model', 'year'),
            'brands' => $brands,
            'models' => $models,
            'years' => $years,
            'vehicle' => $vehicle,
            'fipeError' => $error,
        ]);
    }
}
