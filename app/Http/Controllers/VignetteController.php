<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Models\Vignette;

class VignetteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Vignette::with('vehicle');

        if($plate = $request->query('plate')) {
            $query->WhereHas('vehicle', function ($q) use ($plate) {
                $q->where('plate_number', 'like', "{$plate}%");
            });
        }

        return response()->json($query->get());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'vehicle_id' => ['required', 'exists:vehicles,id'],
            'type' => ['required', 'string', 'max:10'],
            'category' => ['required', 'string', 'max:50'],
            'region' => ['nullable', 'string', 'max:50'],
            'year' => ['required', 'integer'],
            'valid_from' => ['nullable', 'date'],
            'valid_to' => ['nullable', 'date', 'aftor_or_equal:valid_from']
        ]);

        $vignette = Vignette::create($data)->load('vehicle');
        return response()->json($vignette, Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    public function show(Vignette $vignette)
    {
        return response()->json($vignette->load('vehicle'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Vignette $vignette)
    {
        $data = $request->validate([
            'vehicle_id' => ['sometimes', 'exists:vehicles, id'],
            'type' => ['sometimes', 'string', 'max:10'],
            'category' => ['sometimes', 'string', 'max:50'],
            'region' => ['nullable', 'string', 'max:50'],
            'year' => ['sometimes', 'integer'],
            'valid_from' => ['nullable', 'date'],
            'valid_to' => ['nullable', 'date', 'after_or_equal:valid_from']
        ]);

        $vignette->update($data);
        return response()->json($vignette->load('vehicle'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Vignette $vignette)
    {
        $vignette->delete();
        return response()->noContent;
    }
}