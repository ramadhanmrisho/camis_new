<?php

namespace App\Http\Controllers;

use App\Http\Requests\AttachmentTypesRequest;
use App\Models\AttachmentType;
use Illuminate\Http\Request;

class AttachmentTypesController extends Controller
{

    public function __construct()
    {
        //$this->authorizeResource(User::class);
        // $this->authorizeResource(User::class);
        $this->middleware('role_or_permission:system-settings');
    }

    public function index()
    {
        $attachments = AttachmentType::all();
        return view('system.settings.attachments.index', [
            'attachments'=>$attachments,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('system.settings.attachments.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(AttachmentTypesRequest $request, AttachmentType $model)
    {
        $model->create(
            $request->merge([
                'user_id' => auth()->user()->id,
            ])->all()
        );

        return redirect()->route('attachments.index')->withStatus(__('Attachment successfully created.'));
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
    public function edit(AttachmentType $attachment)
    {
        return view('system.settings.attachments.edit', compact('attachment'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(AttachmentTypesRequest $request, AttachmentType $attachmentType)
    {

        $attachmentType->update($request->all());

        return redirect()->route('attachments.index')->withStatus(__('Attachment successfully updated.'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(AttachmentType $attachmentType)
    {
        $attachmentType->delete();

        return redirect()->route('attachments.index')->withStatus(__('Attachment successfully deleted.'));
    }
}
