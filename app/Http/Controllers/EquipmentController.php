<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\Site;
use Illuminate\Http\Request;

class EquipmentController extends Controller
{
    public function __construct() 
    {
        $this->middleware(['auth']);
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $equipments = Equipment::with('site')->get();
        $sites= Site::all();
        return view('equipment.index', compact('equipments','sites'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $sites =Site::all();
        return view('equipment.create', compact('sites'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string',
            'serial_number' => 'required|unique:equipments,serial_number',
            'conditions' => 'required|string',
            'status' => 'required|string',
            'site_id' => 'required|exists:sites,id'

        ]);

        $equipment = Equipment::create([
            'name' => $request->name,
            'category'=> $request->category,
            'serial_number' => $request->serial_number,
            'conditions' => $request->conditions,
            'status' =>$request->status,
            'site_id' =>$request->site_id,
        ]);
        return redirect()->route('equipment.index')
            ->with('succss', "equipment has been created successfully.");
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
    public function edit(string $id)
    {
        $equipments = Equipment::pluck('name');
        return view('equipment.edit', compact('equipments'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Equipment $equipment)
    {
       

               $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string',
            'serial_number' => 'required|unique:equipments,serial_number,' . $equipment->id,
            'conditions' => 'required|string',
            'status' => 'required|string',
            'site_id' => 'required|exists:sites,id'

        ]);

        $equipment->update([
            'name' => $request->name,
            'category'=> $request->category,
            'serial_number' => $request->serial_number,
            'conditions' => $request->conditions,
            'status' =>$request->status,
            'site_id' =>$request->site_id,
        ]);
        return redirect()->route('equipment.index')
         ->with('success', "equipment has been created successfully.");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Equipment $equipment)
    {
        $equipment->delete();
        return redirect()->route('equipment.index')
            ->with('success', 'equipment deleted successfully');
    }
}
