<?php

namespace App\Http\Controllers;

use App\Http\Requests\BenefitTypeRequest;
use App\Models\BenefitType;
use Illuminate\Http\Request;

class BenefitTypeController extends Controller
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
        $benefit_types = BenefitType::all();
        return view('system.settings.benefit_types.index', [
            'benefit_types'=>$benefit_types,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('system.settings.benefit_types.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(BenefitTypeRequest $request, BenefitType $model)
    {
        $model->create(
            $request->merge([
                'created_by' => auth()->user()->id,
            ])->all()
        );

        return redirect()->route('benefit_types.index')->withStatus(__('Benefit Type created successfully.'));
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
    public function edit(BenefitType $benefitType)
    {
        return view('system.settings.benefit_types.edit', compact('benefitType'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(BenefitTypeRequest $request, BenefitType $model)
    {
        $model->update($request->all());

        return redirect()->route('benefit_types.index')->withStatus(__('Benefit Type successfully updated.'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(BenefitType $benefitType)
    {
        $benefitType->delete();

        return redirect()->route('benefit_types.index')->withStatus(__(' Benefit Type successfully deleted.'));
    }
}
