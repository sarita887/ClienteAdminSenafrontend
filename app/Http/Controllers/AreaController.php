<?php

namespace App\Http\Controllers;

use App\Models\Area;
use Illuminate\Http\Request;

class AreaController extends Controller
{
    public function index()
    {
        $areas = Area::all();
        return response()->json($areas, 200);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $area = Area::create($request->all());
        return response()->json($area, 201);
    }

    public function show(Area $area)
    {
        return response()->json($area, 200);
    }

    public function update(Request $request, Area $area)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $area->update($request->all());
        return response()->json($area, 200);
    }

    public function destroy(Area $area)
    {
        $area->delete();
        return response()->json(['message' => 'Área eliminada correctamente'], 200);
    }
}