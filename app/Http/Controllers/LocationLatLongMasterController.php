<?php

namespace App\Http\Controllers;

use App\Models\LocationLatLongMaster;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class LocationLatLongMasterController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:LocationLatLongMaster-Index|LocationLatLongMaster-Create|LocationLatLongMaster-Edit|LocationLatLongMaster-Delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:LocationLatLongMaster-Create', ['only' => ['create', 'store']]);
        $this->middleware('permission:LocationLatLongMaster-Edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:LocationLatLongMaster-Delete', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $locations = LocationLatLongMaster::orderBy('id', 'desc')->get();
        return view('location_lat_long_master.index', compact('locations'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('location_lat_long_master.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'office_name' => 'required|string|max:255',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'radius' => 'required|numeric|min:0',
            'description' => 'nullable|string|max:1000',
        ]);

        try {
            LocationLatLongMaster::create([
                'office_name' => $request->office_name,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'radius' => $request->radius,
                'description' => $request->description,
            ]);

            return redirect()->route('location-lat-long-master.index')->with('update', 'Office Location Created Successfully.');
        } catch (\Exception $e) {
            Log::error('Location Store Error: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Something went wrong.');
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $location = LocationLatLongMaster::findOrFail($id);
        return view('location_lat_long_master.edit', compact('location'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'office_name' => 'required|string|max:255',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'radius' => 'required|numeric|min:0',
            'description' => 'nullable|string|max:1000',
        ]);

        try {
            $location = LocationLatLongMaster::findOrFail($id);
            $location->update([
                'office_name' => $request->office_name,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'radius' => $request->radius,
                'description' => $request->description,
            ]);

            return redirect()->route('location-lat-long-master.index')->with('update', 'Office Location Updated Successfully.');
        } catch (\Exception $e) {
            Log::error('Location Update Error: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Something went wrong.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $location = LocationLatLongMaster::findOrFail($id);
            $location->delete();
            return redirect()->route('location-lat-long-master.index')->with('update', 'Office Location Deleted Successfully.');
        } catch (\Exception $e) {
            Log::error('Location Delete Error: ' . $e->getMessage());
            return back()->with('error', 'Something went wrong.');
        }
    }
}
