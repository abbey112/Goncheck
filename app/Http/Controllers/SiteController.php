<?php

namespace App\Http\Controllers;
use App\Models\Site;
use App\Models\User;
use Illuminate\Http\Request;

class SiteController extends Controller
{

    public function __construct() {
        $this->middleware(['auth'] );
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //$users = User::with('roles')->get();
        $sites = site::all();
        return view('site.index', compact('sites'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         if (!auth()->user()->hasRole('admin')) {
        return redirect()
            ->back()
            ->route('site.index')
            ->with('error', 'You are not allowed to create a site.');
    }
        
        return view('site.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $request->validate([
            'site_name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'description' => 'nullable|string|max:255'
        ]);

        $site = Site::create([
            'site_name' => $request->site_name,
            'location'=> $request->location,
            'description' => $request->description,
        ]);
       //dd(auth()->user->roles->pluck('name'));
        return redirect()->route('site.index')->with('Succss', "Site has been Created Successfully.");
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
    public function edit(Site $site)
    {
        $sites = Site::pluck('name');
        return view('site.edit', compact('sites'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Site $site)
    {
         if (!auth()->user()->hasRole('admin')) {
        return redirect()
            ->route('site.index')
            ->with('error', 'You are not allowed to update a site.');
    }
           $request->validate([
            'site_name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'description' => 'nullable|string|max:255'
        ]);

        $site->update([
            'site_name' => $request->site_name,
            'location'=> $request->location,
            'description' => $request->description,
        ]);
        return redirect()->route('site.index')
            ->with('Success', 'Site has been updated Successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Site $site)
    {
        $site->delete();
        return redirect()->route('site.index')
            ->with('Success', 'Site deleted Successfully.');
    }
}
