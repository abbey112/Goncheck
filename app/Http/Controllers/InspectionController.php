<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\Inspection;
use Illuminate\Http\Request;

class InspectionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $inspections = Inspection::with('equipment')->get();
        $equipments = Equipment::all();
        return view('inspection.index', compact('inspections', 'equipments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $equipments = Equipment::all();
        return view('inspection.create', compact('equipments'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
          $request->validate([
            'inspection_date' => 'required|date',
            'equipment_id' => 'required|exists:equipments,id',
            'checklist_result' => 'required|string',
            'remarks' => 'nullable|string',

        ]);

           $inspection = Inspection::create([
            'inspection_date' => $request->inspection_date,
            'equipment_id'=> $request->equipment_id,
            'checklist_result' => $request->checklist_result,
            'user_id' => auth()->id(),
            'remarks' =>$request->remarks,
        ]);
       // $user = $request->user();
        return redirect()->route('inspection.index')
            ->with('succes', 'inspection created successfully.');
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
    public function edit(Inspection $inspection)
    {
        $inspections = Inspection::pluck('name');
        return view('inspection.edit', compact('inspections'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Inspection $inspection)
    {
        $request->validate([
            'inspection_date' => 'required|date',
            'equipment_id' => 'required|exists:equipments,id',
            'checklist_result' => 'required|string',
            'remarks' => 'nullable|string',

        ]);

       $inspection->update([
            'inspection_date' => $request->inspection_date,
            'equipment_id'=> $request->equipment_id,
            'checklist_result' => $request->checklist_result,
            'user_id' => auth()->id(),
            'remarks' =>$request->remarks,
        ]);

        return redirect()->route('inspection.index')
            ->with('success', 'inspection has been created successfully,');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Inspection $inspection)
    {
        $inspection->delete();

       return redirect()->route('inspection.index')
            ->with('success', 'inspection has been deleted successfully,');
    }
}
