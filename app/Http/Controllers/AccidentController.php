<?php

namespace App\Http\Controllers;

use App\Models\Accident;
use App\Models\Equipment;
use App\Models\Site;
use Illuminate\Database\Schema\SqliteSchemaState;
use Illuminate\Http\Request;

class AccidentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $accidents = Accident::with('equipment', 'site')->get();
        $equipments =Equipment::get();
        $sites = Site::get();
        return view('accident.index', compact('accidents', 'equipments','sites'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $equipments = Equipment::get();
        $sites = Site::get();
        return view('accident.create', compact('equipments', 'sites'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
            $request->validate([
            'accident_date' => 'required|date',
            'equipment_id' => 'required|exists:equipments,id',
            'site_id' => 'required|exists:sites,id',
            'injury_level' => 'required|string',
            'description' => 'nullable|string',

        ]);
        $accident = Accident::create([
            'accident_date' => $request->accident_date,
            'equipment_id'=> $request->equipment_id,
            'site_id' => $request->site_id,
            'reported_by' => auth()->id(),
            'description' =>$request->description,
        ]);
        return redirect()->route('accident.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Accident $accident)
    {
        $accidents = Accident::pluck('name');
        return view('accident.show',compact('accidents'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Accident $accident)
    {
        $request->validate([
            'accident_date' => 'required|date',
            'equipment_id' => 'required|exists:equipments,id',
            'site_id' => 'required|exists:sites,id',
            'injury_level' => 'required|string',
            'description' => 'nullable|string',

        ]);
        $accident->update([
            'accident_date' => $request->accident_date,
            'equipment_id'=> $request->equipment_id,
            'site_id' => $request->site_id,
            'description' =>$request->description,
        ]);
        return redirect()->route('accident.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Accident $accident)
    {
        $accident->delete();
        return redirect()->route('accident.index');
    }
}
