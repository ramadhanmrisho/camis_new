<?php

namespace App\Http\Controllers;

use App\Http\Requests\SubjectMatterRequest;
use App\Models\BenefitType;
use App\Models\SubjectMatter;
use Illuminate\Http\Request;

class SubjectMatterController extends Controller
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

        $subject_matters = SubjectMatter::all();
        return view('system.settings.subject_matters.index', [
            'subject_matters'=>$subject_matters,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $benefit_types = BenefitType::all();
        return view('system.settings.subject_matters.create',['benefit_types'=>$benefit_types]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(SubjectMatterRequest $request, SubjectMatter $model)
    {
        $model->create(
            $request->merge([
                'created_by' => auth()->user()->id,
            ])->all()
        );

        return redirect()->route('subject_matter.index')->withStatus(__('Subject Matter successfully created.'));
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
    public function edit(SubjectMatter $subjectMatter)
    {
        $benefit_types = BenefitType::all();
        return view('system.settings.subject_matters.edit', compact('subjectMatter','benefit_types'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(SubjectMatterRequest $request, SubjectMatter $subjectMatter)
    {

        $subjectMatter->update($request->all());

        return redirect()->route('subject_matter.index')->withStatus(__('Subject Matter successfully updated.'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(SubjectMatter $subjectMatter)
    {
        $subjectMatter->delete();

        return redirect()->route('subject_matter.index')->withStatus(__('Subject Matter successfully deleted.'));
    }
}
