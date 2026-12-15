<?php

namespace App\Http\Controllers;

use App\Http\Requests\WCFDGMailRequest;
use App\Models\DGMail;
use Illuminate\Http\Request;

class WCFDGMailController extends Controller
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
        $wcf_dg_mails = DGMail::all();
        return view('system.settings.dg_mail.index', [
            'wcf_dg_mails'=>$wcf_dg_mails,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('system.settings.dg_mail.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(WCFDGMailRequest $request, DGMail $model)
    {
        $model->create(
            $request->merge([
                //'user_id' => auth()->user()->id,
            ])->all()
        );

        return redirect()->route('wcf_dg_mail.index')->withStatus(__('Email Added successfully.'));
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
    public function edit(DGMail $wcf_dg_mail)
    {
        //dd($DGMail);
        return view('system.settings.dg_mail.edit', compact('wcf_dg_mail'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(WCFDGMailRequest $request, DGMail $wcf_dg_mail)
    {

        $wcf_dg_mail->update($request->all());

        return redirect()->route('wcf_dg_mail.index')->withStatus(__('Email successfully updated.'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(DGMail $mail)
    {
        $mail->delete();

        return redirect()->route('wcf_dg_mail.index')->withStatus(__('Email successfully deleted.'));
    }
}
