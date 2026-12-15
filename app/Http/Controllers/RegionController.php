<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegionRequest;
use App\Region;
use Illuminate\Http\Request;

class RegionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function __construct()
    {
        //$this->authorizeResource(User::class);
        // $this->authorizeResource(User::class);
        $this->middleware('role_or_permission:system-settings');
    }

    public function index()
    {
        $regions = Region::all();
        return view('system.settings.regions.index', [
            'regions'=>$regions,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('system.settings.regions.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(RegionRequest $request, Region $model)
    {
        $model->create(
            $request->merge([
                'user_id' => auth()->user()->id,
            ])->all()
        );

        return redirect()->route('regions.index')->withStatus(__('Region successfully created.'));
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Region $region)
    {
        return view('system.settings.regions.edit', compact('region'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(RegionRequest $request, Region $region)
    {

        $region->update($request->all());

        return redirect()->route('regions.index')->withStatus(__('Region successfully updated.'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Region $region)
    {
        $region->delete();

        return redirect()->route('regions.index')->withStatus(__('Region successfully deleted.'));
    }
}
